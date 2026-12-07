
# Authentication Session Structure

## Overview

The application stores authenticated user information
inside the `admin` session key.

## Example

```json
{
  "admin": {
    "user_no": 1,
    "name": "Toyota Admin",
    "modules": [1, 2],
    "access": ["admin/vehicles", "admin/variants"],
  }
}
```
