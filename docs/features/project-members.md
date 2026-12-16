# Project Members

## Add a member

Send `POST /api/v1/projects/{projectId}/members` using HTTP Basic authentication with the caller's email and password. The JSON body contains the ID of an existing user and the role to assign in the target project.

```json
{
  "user_id": "60deade4-bb2d-4559-8f94-829035c597bf",
  "role": "qa"
}
```

Allowed roles are `admin`, `qa`, and `developer`. A user can belong to multiple projects and have a different role in each.

Creating a project adds its owner as a member with the `admin` role. The handler checks whether the caller is an admin in the target project, so both the owner and another admin of that project can add members.

## Manual API validation

These scenarios were exercised through the API with an isolated PostgreSQL database. The membership and role were also checked in the database.

| Scenario | Verified result |
| --- | --- |
| The owner or another admin of the target project adds an existing user | `204 No Content`. The membership is saved with the requested role. |
| The request has no credentials | `401 Unauthorized`. |
| The caller is authenticated and lacks admin permission in the target project | `403 Forbidden`. |
| An admin tries to add an existing member with a different role | `409 Conflict`. The original membership and role are preserved. |
| An admin tries to add a member to an archived project | `409 Conflict`. The membership list is unchanged. |
