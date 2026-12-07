
# Authentication Session Structure

## Overview

The application stores authenticated user information
inside the `auth` session key.

## Session Schema

| Field | Type | Required | Description |
|---|---|---|---|
| user_id | integer | Yes | Authenticated user's ID |
| username | string | Yes | User's username |
| full_name | string | Yes | User's display name |
| modules | array | Yes | Authorized modules |
| authenticated_at | integer | Yes | Authentication timestamp |

## Example

```json
{
  "auth": {
    "user_id": 1,
    "username": "admin",
    "full_name": "Toyota Admin",
    "modules": ["users", "vehicles"],
    "authenticated_at": 1796634000
  }
}
```

## Lifecycle

### Login
- Validate user credentials.
- Regenerate the session ID.
- Store authenticated user information.

### Logout
- Remove authentication information.
- Invalidate the session as appropriate.

## Security Rules

- Never store passwords or password hashes.
- Never trust client-submitted user IDs for authorization.
- Authorization must be checked server-side.
- Regenerate the session ID upon successful authentication.

## Related Tests

- AuthenticationTest::testLoginCreatesAuthenticationSession
- AuthenticationTest::testLogoutRemovesAuthenticationSession
- AuthenticationTest::testUnauthenticatedUserCannotAccessProtectedPage
