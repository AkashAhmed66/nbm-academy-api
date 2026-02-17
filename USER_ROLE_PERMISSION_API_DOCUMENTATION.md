# User, Role, and Permission Management API Documentation

This document provides comprehensive information about the User, Role, and Permission management APIs.

## Authentication

All endpoints require:
- **Authentication**: Bearer Token (via Laravel Passport)
- **Authorization**: Admin or Superadmin role

Add the following header to all requests:
```
Authorization: Bearer YOUR_ACCESS_TOKEN
```

## User Management API

### 1. Get All Users (with pagination)

**Endpoint:** `GET /api/users`

**Query Parameters:**
- `per_page` (optional): Number of items per page (default: 15)
- `page` (optional): Page number

**Example Request:**
```http
GET /api/users?per_page=10&page=1
Authorization: Bearer YOUR_ACCESS_TOKEN
```

**Example Response:**
```json
{
    "current_page": 1,
    "data": [
        {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "roles": [
                {
                    "id": 1,
                    "name": "admin",
                    "guard_name": "api"
                }
            ],
            "permissions": []
        }
    ],
    "total": 50,
    "per_page": 10,
    "last_page": 5
}
```

---

### 2. Create User

**Endpoint:** `POST /api/users`

**Request Body:**
```json
{
    "name": "Jane Doe",
    "email": "jane@example.com",
    "password": "password123",
    "roles": ["user", "instructor"],
    "permissions": ["edit-courses"]
}
```

**Fields:**
- `name` (required): User's full name
- `email` (required): Valid and unique email
- `password` (required): Minimum 6 characters
- `roles` (optional): Array of role names
- `permissions` (optional): Array of permission names

**Example Response:**
```json
{
    "message": "User created successfully",
    "user": {
        "id": 2,
        "name": "Jane Doe",
        "email": "jane@example.com",
        "roles": [
            {
                "id": 2,
                "name": "user",
                "guard_name": "api"
            }
        ],
        "permissions": []
    }
}
```

---

### 3. Get Single User

**Endpoint:** `GET /api/users/{id}`

**Example Request:**
```http
GET /api/users/1
Authorization: Bearer YOUR_ACCESS_TOKEN
```

**Example Response:**
```json
{
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "roles": [...],
    "permissions": [...]
}
```

---

### 4. Update User

**Endpoint:** `PUT /api/users/{id}`

**Request Body:**
```json
{
    "name": "John Updated",
    "email": "john.updated@example.com",
    "password": "newpassword123",
    "roles": ["admin"],
    "permissions": ["manage-users"]
}
```

**Note:** All fields are optional. Only include fields you want to update.

**Example Response:**
```json
{
    "message": "User updated successfully",
    "user": {
        "id": 1,
        "name": "John Updated",
        "email": "john.updated@example.com",
        "roles": [...],
        "permissions": [...]
    }
}
```

---

### 5. Delete User

**Endpoint:** `DELETE /api/users/{id}`

**Example Request:**
```http
DELETE /api/users/1
Authorization: Bearer YOUR_ACCESS_TOKEN
```

**Example Response:**
```json
{
    "message": "User deleted successfully"
}
```

**Note:** You cannot delete your own account.

---

## Role Management API

### 1. Get All Roles (with pagination)

**Endpoint:** `GET /api/roles`

**Query Parameters:**
- `per_page` (optional): Number of items per page (default: 15)
- `page` (optional): Page number

**Example Request:**
```http
GET /api/roles?per_page=10
Authorization: Bearer YOUR_ACCESS_TOKEN
```

**Example Response:**
```json
{
    "current_page": 1,
    "data": [
        {
            "id": 1,
            "name": "admin",
            "guard_name": "api",
            "permissions": [
                {
                    "id": 1,
                    "name": "manage-users",
                    "guard_name": "api"
                }
            ]
        }
    ],
    "total": 5,
    "per_page": 10
}
```

---

### 2. Create Role

**Endpoint:** `POST /api/roles`

**Request Body:**
```json
{
    "name": "moderator",
    "guard_name": "api",
    "permissions": ["edit-posts", "delete-comments"]
}
```

**Fields:**
- `name` (required): Unique role name
- `guard_name` (optional): Default is "api"
- `permissions` (optional): Array of permission names

**Example Response:**
```json
{
    "message": "Role created successfully",
    "role": {
        "id": 3,
        "name": "moderator",
        "guard_name": "api",
        "permissions": [...]
    }
}
```

---

### 3. Get Single Role

**Endpoint:** `GET /api/roles/{id}`

**Example Request:**
```http
GET /api/roles/1
Authorization: Bearer YOUR_ACCESS_TOKEN
```

---

### 4. Update Role

**Endpoint:** `PUT /api/roles/{id}`

**Request Body:**
```json
{
    "name": "super-moderator",
    "permissions": ["edit-posts", "delete-comments", "ban-users"]
}
```

**Example Response:**
```json
{
    "message": "Role updated successfully",
    "role": {
        "id": 3,
        "name": "super-moderator",
        "permissions": [...]
    }
}
```

---

### 5. Delete Role

**Endpoint:** `DELETE /api/roles/{id}`

**Example Response:**
```json
{
    "message": "Role deleted successfully"
}
```

**Note:** System roles (admin, superadmin) cannot be deleted.

---

## Permission Management API

### 1. Get All Permissions (with pagination)

**Endpoint:** `GET /api/permissions`

**Query Parameters:**
- `per_page` (optional): Number of items per page (default: 15)
- `page` (optional): Page number

**Example Request:**
```http
GET /api/permissions?per_page=20
Authorization: Bearer YOUR_ACCESS_TOKEN
```

**Example Response:**
```json
{
    "current_page": 1,
    "data": [
        {
            "id": 1,
            "name": "manage-users",
            "guard_name": "api"
        },
        {
            "id": 2,
            "name": "edit-courses",
            "guard_name": "api"
        }
    ],
    "total": 15,
    "per_page": 20
}
```

---

### 2. Create Permission

**Endpoint:** `POST /api/permissions`

**Request Body:**
```json
{
    "name": "delete-courses",
    "guard_name": "api"
}
```

**Fields:**
- `name` (required): Unique permission name
- `guard_name` (optional): Default is "api"

**Example Response:**
```json
{
    "message": "Permission created successfully",
    "permission": {
        "id": 10,
        "name": "delete-courses",
        "guard_name": "api"
    }
}
```

---

### 3. Get Single Permission

**Endpoint:** `GET /api/permissions/{id}`

**Example Request:**
```http
GET /api/permissions/1
Authorization: Bearer YOUR_ACCESS_TOKEN
```

---

### 4. Update Permission

**Endpoint:** `PUT /api/permissions/{id}`

**Request Body:**
```json
{
    "name": "delete-all-courses"
}
```

**Example Response:**
```json
{
    "message": "Permission updated successfully",
    "permission": {
        "id": 10,
        "name": "delete-all-courses",
        "guard_name": "api"
    }
}
```

---

### 5. Delete Permission

**Endpoint:** `DELETE /api/permissions/{id}`

**Example Response:**
```json
{
    "message": "Permission deleted successfully"
}
```

---

## Error Responses

### 401 Unauthorized
```json
{
    "message": "Unauthenticated."
}
```

### 403 Forbidden
```json
{
    "message": "This action is unauthorized."
}
```

### 404 Not Found
```json
{
    "message": "User not found"
}
```

### 422 Validation Error
```json
{
    "message": "The given data was invalid.",
    "errors": {
        "email": [
            "The email has already been taken."
        ],
        "password": [
            "The password must be at least 6 characters."
        ]
    }
}
```

---

## Testing with Postman/cURL

### Example cURL Commands

**1. Login as Admin:**
```bash
curl -X POST http://localhost/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@example.com",
    "password": "password"
  }'
```

**2. Create a User:**
```bash
curl -X POST http://localhost/api/users \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "name": "Test User",
    "email": "test@example.com",
    "password": "password123",
    "roles": ["user"]
  }'
```

**3. Get All Users:**
```bash
curl -X GET http://localhost/api/users?per_page=10 \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

**4. Update a User:**
```bash
curl -X PUT http://localhost/api/users/2 \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "name": "Updated Name",
    "roles": ["instructor"]
  }'
```

**5. Delete a User:**
```bash
curl -X DELETE http://localhost/api/users/2 \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

---

## Middleware & Security

All these endpoints are protected by:
1. **auth:api** - Requires valid authentication token
2. **role:admin|superadmin** - Requires admin or superadmin role

Users without proper authorization will receive a 403 Forbidden response.

---

## Notes

- All user passwords are automatically hashed using bcrypt
- When updating users, only include the fields you want to change
- The `roles` and `permissions` arrays will sync (replace) existing roles/permissions when updated
- Pagination is applied to all list endpoints (index methods)
- System roles (admin, superadmin) are protected from deletion
- Users cannot delete their own accounts
- All timestamps are in ISO 8601 format
