# HRMS API Authentication Documentation

Base URL: `{VITE_API_URL}/api/v1`

All protected endpoints require the header:

```
Authorization: Bearer <token>
Accept: application/json
```

---

## POST /auth/register

Register a new user account.

### Request Headers
```
Content-Type: application/json
Accept: application/json
```

### Request Body
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

### Response 201 Created
```json
{
  "message": "User registered successfully.",
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "email_verified_at": null,
      "is_active": true,
      "employee": null,
      "created_at": "2026-06-15T12:00:00.000000Z",
      "updated_at": "2026-06-15T12:00:00.000000Z"
    },
    "token": "1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx"
  }
}
```

### Response 422 Validation Error
```json
{
  "message": "The email field must be a valid email address.",
  "errors": {
    "email": ["The email field must be a valid email address."]
  }
}
```

---

## POST /auth/login

Authenticate and receive an access token.

### Request Headers
```
Content-Type: application/json
Accept: application/json
```

### Request Body
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

### Response 200 OK
```json
{
  "message": "Login successful.",
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "email_verified_at": null,
      "is_active": true,
      "employee": null,
      "created_at": "2026-06-15T12:00:00.000000Z",
      "updated_at": "2026-06-15T12:00:00.000000Z"
    },
    "token": "1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx"
  }
}
```

### Response 401 Unauthorized
```json
{
  "message": "The provided credentials are incorrect."
}
```

---

## POST /auth/logout

Revoke the current access token.

### Request Headers
```
Authorization: Bearer <token>
Accept: application/json
```

### Response 200 OK
```json
{
  "message": "Logged out successfully."
}
```

### Response 401 Unauthorized
```json
{
  "message": "Unauthenticated."
}
```

---

## GET /auth/me

Retrieve the authenticated user's profile.

### Request Headers
```
Authorization: Bearer <token>
Accept: application/json
```

### Response 200 OK
```json
{
  "message": "User profile retrieved successfully.",
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "email_verified_at": null,
    "is_active": true,
    "employee": {
      "id": 1,
      "user_id": 1,
      "employee_number": "EMP001",
      "first_name": "John",
      "last_name": "Doe",
      "email": "john@example.com",
      "phone": "08123456789",
      "gender": "male",
      "birth_date": "1990-01-01",
      "address": "Jl. Merdeka No. 1",
      "national_id": "3175010101900001",
      "department": null,
      "position": null,
      "manager": null,
      "work_schedule": null,
      "employment_status": "permanent",
      "join_date": "2024-01-01",
      "resign_date": null,
      "status": "active",
      "basic_salary": "5000000.00",
      "photo_path": null,
      "created_at": "2026-06-15T12:00:00.000000Z",
      "updated_at": "2026-06-15T12:00:00.000000Z"
    },
    "created_at": "2026-06-15T12:00:00.000000Z",
    "updated_at": "2026-06-15T12:00:00.000000Z"
  }
}
```

> **Note:** The `employee` field is included only when the user has an associated employee record. Otherwise it is `null`.

### Response 401 Unauthorized
```json
{
  "message": "Unauthenticated."
}
```

---

## Protected Routes

All existing resource routes under `/api/v1/*` are now protected by `auth:sanctum` middleware.

Example:

```
GET /api/v1/employees
Authorization: Bearer <token>
Accept: application/json
```

If the token is missing or invalid, the API returns:

```json
{
  "message": "Unauthenticated."
}
```
with HTTP status `401`.
