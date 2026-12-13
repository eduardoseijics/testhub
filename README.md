# TestHub

TestHub is a work-in-progress app for organizing test suites, test cases, and steps. I'm building it to learn Domain-Driven Design (DDD) by modeling workflows I encounter in QA.

I'm reading *Learning Domain-Driven Design* by Vlad Khononov and using TestHub to put the ideas into practice as I go.

<img src="./docs/imgs/book.png" alt="Cover of the Brazilian edition of Learning Domain-Driven Design by Vlad Khononov" width="180" />

Big thanks to [@RafaelSandrigo](https://github.com/RafaelSandrigo) for lending me his copy of the book!

## What I'm learning

### Value Objects

Value objects are my favorite part so far. In TestHub, `Email` checks the address format and normalizes it to lowercase when it's created. I like how that gives the registration flow a value that already follows the domain's rules.

### Commands and Handlers

I'm using commands and handlers to give each use case a clear entry point. `RegisterUserCommand` carries the registration data, and `RegisterUserHandler` coordinates the use case. The `User` entity creates the initial user state and records a `UserRegistered` domain event.

### Aggregates

The `Project` aggregate is where I'm exploring how to keep business rules close to the state they protect. It controls changes to its membership, prevents duplicate members, and keeps the project owner from being removed.

## Current status

Project creation and user registration are in progress. Test suite, case, and step management are planned.

The app uses Symfony and Doctrine ORM.

## Local development

Install Docker with Compose and run the following from the project root. On WSL with Docker Desktop, enable integration for your distro.

- First setup: `docker compose run --build --rm app composer install`
- Daily development: `docker compose up`
- After dependencies change: `docker compose run --rm app composer install`

Composer dependencies persist in the `app_vendor` volume. The code is mounted into the PHP container, so edits show up without rebuilding.

The app listens at `http://localhost:8080`. If that port is unavailable, run `TESTHUB_PORT=8081 docker compose up` and use `http://localhost:8081`.

To run a Symfony console command, use `docker compose exec app php bin/console about`.

Compose sets `DATABASE_URL` and `MAILER_DSN` to use its PostgreSQL and Mailpit services without editing `.env.local`. PostgreSQL keeps its existing volume, and migrations are run manually when needed.
