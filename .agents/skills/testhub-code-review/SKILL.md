---
name: testhub-code-review
description: Review local changes, commits, Git ranges, or a supplied diff for TestHub. Identify code regressions and run the relevant checks.
---

# TestHub code review

Read the applicable `AGENTS.md`. Work in review mode and edit files only if the user asks for fixes.

## Scope

- Review the specified diff, commit, or range. For an externally supplied diff, use the corresponding versions of the files when available. If you need to use the checkout as approximate context, disclose that.
- If no scope is specified, use `git status --short`, `git diff --cached`, `git diff`, and `git ls-files --others --exclude-standard`. Inspect relevant new files and consider the combined effect of staged and unstaged changes.
- Read affected callers, tests, and configuration when they help demonstrate a regression. Confirm that the diff introduced or worsened the problem.

## Checks

- Find the relevant commands in the manifests, documentation, and CI configuration in the checkout. Run lint and formatting checks in check-only mode, with automatic fixes disabled.
- For PHP, run `php -l` on changed files. For manifest changes, consider running `composer --no-plugins --no-scripts validate --no-check-publish`. For Git diffs, run `git diff --check` for the relevant scope and include `git diff --cached --check` when there are staged changes.
- For PHP tests, use `php bin/phpunit` to run the relevant tests, guided by `phpunit.dist.xml` and `tests/bootstrap.php`. Confirm that the runtime and dependencies are available. Before running tests that access the database, confirm that the effective connection points to an isolated test database. Check `APP_ENV`, the effective source of `DATABASE_URL`, the test suffix in `config/packages/doctrine.yaml`, and the PostgreSQL service in `compose.yaml`. Avoid exposing credentials. If the connection remains uncertain, run checks that do not depend on the database and report what remains pending.

## Review points

- Check HTTP methods, URLs, status codes, content types, and response formats for each route. In `config/routes.yaml`, the import with the `/api/v1` prefix overlaps with the broad import of `src/`. Check the routes actually registered when the diff changes attributes or imports. `PingController` returns plain text, and the registration endpoint in `src/Infrastructure/Http/Controller/User/RegisterUserController.php` returns JSON and maps errors. Preserve the contract each consumer relies on.
- Trace deserialized input through commands, handlers, value objects, and repositories in `src/`. Check missing or invalid fields, types, exception handling, and consistency between namespaces, PSR-4 paths, and registration in `config/services.yaml`.
- Check authentication and authorization for the affected operation and resource. For projects and members, follow the controller in `src/Application/Project/Infrastructure/Http/Controller/ProjectController.php`, the handlers, and the domain rules, taking `config/packages/security.yaml` into account.
- For persistence changes, compare Doctrine mappings and migrations in the diff with existing data. Check whether backfills, nullability, uniqueness, foreign keys, and the order of operations allow the change to be applied on PostgreSQL.
- For frontend changes, trace how components load through `templates/base.html.twig`, `importmap.php`, `assets/bootstrap.js`, and the Stimulus controllers in `assets/controllers/`. When the diff connects the interface to a route, compare fields, error states, and expected behavior with the actual HTTP response.

## Output

List findings first, from highest to lowest severity. For each finding, include the severity, file and line, a scenario that reproduces the regression, and its impact. Prioritize issues the author can fix in the diff and omit style issues covered by the linter. If there are no findings, say so directly. Report the checks you ran and their results, along with any relevant checks that remain pending and why.
