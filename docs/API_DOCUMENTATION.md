# FluxaPay Backend API Documentation

This document describes the available backend API routes for FluxaPay.

## Base URL

Local development:

```text
http://localhost:8000/api
```

Production:

```text
https://your-production-domain.com/api
```

## Authentication

FluxaPay uses Laravel Sanctum bearer token authentication for protected routes.

Protected requests should include these headers:

```http
Authorization: Bearer <access_token>
Accept: application/json
Content-Type: application/json
```

Public authentication routes do not require an access token.

---

## Auth Endpoints

### Register

Creates a new user account and returns an access token.

```http
POST /api/register
```

#### Request Body

```json
{
  "name": "Jane Doe",
  "email": "jane@example.com",
  "phone": "08012345678",
  "password": "password123",
  "password_confirmation": "password123"
}
```

#### Required Fields

| Field | Type | Notes |
|---|---|---|
| `name` | string | Required, max 255 characters |
| `email` | string | Required, valid email, unique |
| `phone` | string | Required, unique |
| `password` | string | Required, minimum 8 characters, must be confirmed |
| `password_confirmation` | string | Must match `password` |

#### Example Response

```json
{
  "access_token": "plain-text-token",
  "token_type": "Bearer",
  "user": {
    "id": 1,
    "name": "Jane Doe",
    "email": "jane@example.com",
    "phone": "08012345678",
    "account_number": "2001234567",
    "status": "active",
    "wallets": []
  }
}
```

---

### Login

Authenticates a user and returns an access token.

```http
POST /api/login
```

#### Request Body

```json
{
  "email": "jane@example.com",
  "password": "password123"
}
```

#### Required Fields

| Field | Type | Notes |
|---|---|---|
| `email` | string | Required, valid email |
| `password` | string | Required |

#### Example Response

```json
{
  "access_token": "plain-text-token",
  "token_type": "Bearer",
  "user": {
    "id": 1,
    "name": "Jane Doe",
    "email": "jane@example.com",
    "wallets": []
  }
}
```

#### Error Responses

```json
{
  "email": [
    "Invalid credentials."
  ]
}
```

```json
{
  "message": "Account is suspended."
}
```

---

### Get Current User

Returns the authenticated user with wallets.

```http
GET /api/user
```

#### Headers

```http
Authorization: Bearer <access_token>
```

#### Example Response

```json
{
  "id": 1,
  "name": "Jane Doe",
  "email": "jane@example.com",
  "wallets": []
}
```

---

### Logout

Deletes the current access token.

```http
POST /api/logout
```

#### Headers

```http
Authorization: Bearer <access_token>
```

#### Example Response

```json
{
  "message": "Logged out successfully."
}
```

---

### Set Transaction PIN

Sets a 4-digit transaction PIN for the authenticated user.

```http
POST /api/set-pin
```

#### Headers

```http
Authorization: Bearer <access_token>
```

#### Request Body

```json
{
  "pin": "1234",
  "pin_confirmation": "1234"
}
```

#### Required Fields

| Field | Type | Notes |
|---|---|---|
| `pin` | string | Required, exactly 4 characters, must be confirmed |
| `pin_confirmation` | string | Must match `pin` |

#### Example Response

```json
{
  "message": "Transaction PIN set successfully."
}
```

---

### Change Transaction PIN

Changes the authenticated user's transaction PIN.

```http
POST /api/change-pin
```

#### Headers

```http
Authorization: Bearer <access_token>
```

#### Request Body

```json
{
  "old_pin": "1234",
  "new_pin": "5678",
  "new_pin_confirmation": "5678"
}
```

#### Required Fields

| Field | Type | Notes |
|---|---|---|
| `old_pin` | string | Required, exactly 4 characters |
| `new_pin` | string | Required, exactly 4 characters, must be confirmed |
| `new_pin_confirmation` | string | Must match `new_pin` |

#### Example Response

```json
{
  "message": "Transaction PIN updated successfully."
}
```

#### Error Response

```json
{
  "message": "Old transaction PIN is incorrect."
}
```

---

### Forgot Password

Starts the password reset flow for a user email.

```http
POST /api/forgot-password
```

#### Request Body

```json
{
  "email": "jane@example.com"
}
```

#### Required Fields

| Field | Type | Notes |
|---|---|---|
| `email` | string | Required, valid email |

#### Example Response

```json
{
  "message": "Password reset instructions have been sent to your email.",
  "reset_token": "PREMIUM_RESET_TOKEN_AB12CD34"
}
```

#### Error Response

```json
{
  "message": "Email address not found in our records."
}
```

---

### Reset Password

Resets a user password using a reset token.

```http
POST /api/reset-password
```

#### Request Body

```json
{
  "email": "jane@example.com",
  "token": "PREMIUM_RESET_TOKEN_AB12CD34",
  "password": "newpassword123",
  "password_confirmation": "newpassword123"
}
```

#### Required Fields

| Field | Type | Notes |
|---|---|---|
| `email` | string | Required, valid email |
| `token` | string | Required |
| `password` | string | Required, minimum 8 characters, must be confirmed |
| `password_confirmation` | string | Must match `password` |

#### Example Response

```json
{
  "message": "Your password has been successfully reset."
}
```

#### Error Responses

```json
{
  "message": "User account not found."
}
```

```json
{
  "message": "Invalid or expired reset token."
}
```

---

## Wallet Endpoints

All wallet endpoints require bearer token authentication.

### List Wallets

Returns the authenticated user's wallets with transactions.

```http
GET /api/wallets
```

#### Headers

```http
Authorization: Bearer <access_token>
```

#### Example Response

```json
[
  {
    "id": 1,
    "user_id": 1,
    "currency": "NGN",
    "balance": "10000.00",
    "transactions": []
  }
]
```

---

### Get Wallet by Currency

Returns a wallet for a specific currency with the latest 20 transactions.

```http
GET /api/wallets/{currency}
```

#### Example

```http
GET /api/wallets/NGN
```

#### Headers

```http
Authorization: Bearer <access_token>
```

#### Example Response

```json
{
  "id": 1,
  "user_id": 1,
  "currency": "NGN",
  "balance": "10000.00",
  "transactions": []
}
```

---

### Get Exchange Rates

Returns all exchange rates.

```http
GET /api/wallets/rates
```

#### Headers

```http
Authorization: Bearer <access_token>
```

#### Example Response

```json
[
  {
    "id": 1,
    "from_currency": "NGN",
    "to_currency": "USD",
    "rate": "0.00065"
  }
]
```

---

### Get Transactions

Returns paginated transactions for the authenticated user's wallets.

```http
GET /api/wallets/transactions
```

#### Headers

```http
Authorization: Bearer <access_token>
```

#### Example Response

```json
{
  "data": [
    {
      "id": 1,
      "wallet_id": 1,
      "type": "fund",
      "amount": "5000.00",
      "currency": "NGN",
      "status": "completed"
    }
  ]
}
```

---

### Convert Funds

Converts funds from one wallet currency to another.

```http
POST /api/wallets/convert
```

#### Headers

```http
Authorization: Bearer <access_token>
```

#### Request Body

```json
{
  "from_currency": "NGN",
  "to_currency": "USD",
  "amount": 1000,
  "pin": "1234"
}
```

#### Required Fields

| Field | Type | Notes |
|---|---|---|
| `from_currency` | string | Required |
| `to_currency` | string | Required |
| `amount` | number | Required, minimum `0.01` |
| `pin` | string | Required |

#### Example Response

```json
{
  "message": "Conversion successful.",
  "data": {}
}
```

#### Error Responses

```json
{
  "message": "Invalid transaction PIN."
}
```

```json
{
  "message": "Error message from the service layer."
}
```

---

### Transfer Funds

Transfers funds to another user by email or account number.

```http
POST /api/wallets/transfer
```

#### Headers

```http
Authorization: Bearer <access_token>
```

#### Request Body

```json
{
  "recipient": "2001234567",
  "amount": 500,
  "currency": "NGN",
  "pin": "1234"
}
```

#### Required Fields

| Field | Type | Notes |
|---|---|---|
| `recipient` | string | Required, can be email or account number |
| `amount` | number | Required, minimum `0.01` |
| `currency` | string | Required, exactly 3 characters |
| `pin` | string | Required |

#### Example Response

```json
{
  "message": "Transfer successful.",
  "data": {}
}
```

#### Error Responses

```json
{
  "message": "Invalid transaction PIN."
}
```

```json
{
  "message": "Error message from the service layer."
}
```

---

### Fund Wallet

Creates a wallet funding transaction.

```http
POST /api/wallets/fund
```

#### Headers

```http
Authorization: Bearer <access_token>
```

#### Request Body

```json
{
  "amount": 5000,
  "currency": "NGN"
}
```

#### Required Fields

| Field | Type | Notes |
|---|---|---|
| `amount` | number | Required, minimum `1` |
| `currency` | string | Required, exactly 3 characters |

#### Example Response

```json
{
  "message": "Wallet funded successfully.",
  "transaction": {}
}
```

#### Error Response

```json
{
  "message": "Error message from the service layer."
}
```

---

### Withdraw Funds

Creates a withdrawal request.

```http
POST /api/wallets/withdraw
```

#### Headers

```http
Authorization: Bearer <access_token>
```

#### Request Body

```json
{
  "amount": 2500,
  "currency": "NGN",
  "bank_name": "Example Bank",
  "account_number": "0123456789",
  "account_name": "Jane Doe",
  "pin": "1234"
}
```

#### Required Fields

| Field | Type | Notes |
|---|---|---|
| `amount` | number | Required, minimum `1` |
| `currency` | string | Required, exactly 3 characters |
| `bank_name` | string | Required |
| `account_number` | string | Required |
| `account_name` | string | Required |
| `pin` | string | Required |

#### Example Response

```json
{
  "message": "Withdrawal request submitted.",
  "transaction": {}
}
```

#### Error Responses

```json
{
  "message": "Invalid transaction PIN."
}
```

```json
{
  "message": "Error message from the service layer."
}
```

---

### Resolve Internal Account

Looks up a FluxaPay user by account number.

```http
GET /api/wallets/resolve-account/{account_number}
```

#### Example

```http
GET /api/wallets/resolve-account/2001234567
```

#### Headers

```http
Authorization: Bearer <access_token>
```

#### Example Response

```json
{
  "name": "Jane Doe",
  "account_number": "2001234567"
}
```

#### Error Response

```json
{
  "message": "User not found"
}
```

---

### Resolve External Account

Looks up an external account number.

```http
GET /api/wallets/resolve-external-account/{account_number}
```

#### Example

```http
GET /api/wallets/resolve-external-account/0123456789
```

#### Headers

```http
Authorization: Bearer <access_token>
```

#### Example Response

```json
{
  "account_number": "0123456789",
  "account_name": "Jane Doe",
  "bank_name": "Example Bank"
}
```

#### Error Response

```json
{
  "message": "Invalid account number"
}
```

---

## Admin Endpoints

All admin endpoints require bearer token authentication.

> Note: These routes are grouped under `/api/admin`. The current route file protects them with Sanctum authentication.

### List Users

Returns paginated users with wallets.

```http
GET /api/admin/users
```

#### Headers

```http
Authorization: Bearer <access_token>
```

#### Example Response

```json
{
  "data": [
    {
      "id": 1,
      "name": "Jane Doe",
      "email": "jane@example.com",
      "status": "active",
      "wallets": []
    }
  ]
}
```

---

### Get User Stats

Returns a user, their wallets, and recent transactions.

```http
GET /api/admin/users/{id}
```

#### Example

```http
GET /api/admin/users/1
```

#### Headers

```http
Authorization: Bearer <access_token>
```

#### Example Response

```json
{
  "user": {},
  "wallets": [],
  "recent_transactions": []
}
```

---

### Suspend User

Suspends a user account.

```http
POST /api/admin/users/{id}/suspend
```

#### Example

```http
POST /api/admin/users/1/suspend
```

#### Headers

```http
Authorization: Bearer <access_token>
```

#### Example Response

```json
{
  "message": "User suspended successfully."
}
```

---

### Reactivate User

Reactivates a suspended user account.

```http
POST /api/admin/users/{id}/reactivate
```

#### Example

```http
POST /api/admin/users/1/reactivate
```

#### Headers

```http
Authorization: Bearer <access_token>
```

#### Example Response

```json
{
  "message": "User reactivated successfully."
}
```

---

### List All Transactions

Returns paginated transactions with wallet and user data.

```http
GET /api/admin/transactions
```

#### Headers

```http
Authorization: Bearer <access_token>
```

#### Example Response

```json
{
  "data": [
    {
      "id": 1,
      "wallet_id": 1,
      "type": "withdrawal",
      "amount": "2500.00",
      "currency": "NGN",
      "status": "pending",
      "wallet": {
        "id": 1,
        "user": {
          "id": 1,
          "name": "Jane Doe",
          "email": "jane@example.com"
        }
      }
    }
  ]
}
```

---

### Approve Withdrawal

Approves a pending withdrawal transaction by reference.

```http
POST /api/admin/withdrawals/{reference}/approve
```

#### Example

```http
POST /api/admin/withdrawals/TXN-123456/approve
```

#### Headers

```http
Authorization: Bearer <access_token>
```

#### Example Response

```json
{
  "message": "Withdrawal approved."
}
```

#### Error Response

```json
{
  "message": "Transaction already processed."
}
```

---

## Common Error Responses

### Unauthenticated

```json
{
  "message": "Unauthenticated."
}
```

### Validation Error

```json
{
  "message": "The given data was invalid.",
  "errors": {
    "field": [
      "The field is required."
    ]
  }
}
```

### Invalid Transaction PIN

```json
{
  "message": "Invalid transaction PIN."
}
```

### Generic Service Error

```json
{
  "message": "Error message from the service layer."
}
```