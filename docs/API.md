# InvoiceRemindr API Documentation

This document describes the REST API endpoints for InvoiceRemindr.

## Base URL

- **Development**: `http://localhost:8000/api`
- **Production**: `https://your-domain.com/api`

## Authentication

InvoiceRemindr uses Laravel Sanctum for API authentication. Include the Bearer token in the Authorization header:

```
Authorization: Bearer your-token-here
```

## Response Format

All API responses are in JSON format with the following structure:

### Success Response
```json
{
  "data": { ... },
  "message": "Success message"
}
```

### Error Response
```json
{
  "message": "Error message",
  "errors": {
    "field": ["Validation error message"]
  }
}
```

### Paginated Response
```json
{
  "data": [...],
  "current_page": 1,
  "last_page": 10,
  "per_page": 15,
  "total": 150,
  "from": 1,
  "to": 15
}
```

## Endpoints

### Authentication

#### Register User
```http
POST /api/register
```

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "timezone": "Europe/Berlin",
  "language": "en"
}
```

**Response:**
```json
{
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "timezone": "Europe/Berlin",
    "language": "en",
    "created_at": "2024-01-01T00:00:00.000000Z"
  },
  "token": "1|abc123..."
}
```

#### Login User
```http
POST /api/login
```

**Request Body:**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response:**
```json
{
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "timezone": "Europe/Berlin",
    "language": "en"
  },
  "token": "1|abc123..."
}
```

#### Logout User
```http
POST /api/logout
```

**Headers:**
```
Authorization: Bearer your-token-here
```

**Response:**
```json
{
  "message": "Successfully logged out"
}
```

#### Get Current User
```http
GET /api/user
```

**Headers:**
```
Authorization: Bearer your-token-here
```

**Response:**
```json
{
  "id": 1,
  "name": "John Doe",
  "email": "john@example.com",
  "timezone": "Europe/Berlin",
  "language": "en",
  "created_at": "2024-01-01T00:00:00.000000Z"
}
```

### Invoices

#### List Invoices
```http
GET /api/invoices
```

**Query Parameters:**
- `page` (optional): Page number (default: 1)
- `is_paid` (optional): Filter by payment status (true/false)
- `overdue` (optional): Filter overdue invoices (true)
- `upcoming` (optional): Filter upcoming invoices (true)
- `search` (optional): Search in invoice number or client name

**Headers:**
```
Authorization: Bearer your-token-here
```

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "invoice_number": "INV-2024-001",
      "invoice_date": "2024-01-15",
      "due_date": "2024-02-15",
      "amount": "1500.00",
      "currency": "EUR",
      "is_paid": false,
      "paid_at": null,
      "client": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com"
      },
      "reminder_schedule": {
        "id": 1,
        "name": "Default Schedule"
      }
    }
  ],
  "current_page": 1,
  "last_page": 1,
  "per_page": 15,
  "total": 1
}
```

#### Create Invoice
```http
POST /api/invoices
```

**Request Body:**
```json
{
  "client_id": 1,
  "reminder_schedule_id": 1,
  "invoice_number": "INV-2024-001",
  "invoice_date": "2024-01-15",
  "due_date": "2024-02-15",
  "amount": 1500.00,
  "currency": "EUR"
}
```

**Headers:**
```
Authorization: Bearer your-token-here
```

**Response:**
```json
{
  "id": 1,
  "client_id": 1,
  "reminder_schedule_id": 1,
  "invoice_number": "INV-2024-001",
  "invoice_date": "2024-01-15",
  "due_date": "2024-02-15",
  "amount": "1500.00",
  "currency": "EUR",
  "is_paid": false,
  "paid_at": null,
  "client": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com"
  },
  "reminder_schedule": {
    "id": 1,
    "name": "Default Schedule"
  }
}
```

#### Get Invoice
```http
GET /api/invoices/{id}
```

**Headers:**
```
Authorization: Bearer your-token-here
```

**Response:**
```json
{
  "id": 1,
  "invoice_number": "INV-2024-001",
  "invoice_date": "2024-01-15",
  "due_date": "2024-02-15",
  "amount": "1500.00",
  "currency": "EUR",
  "is_paid": false,
  "paid_at": null,
  "client": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "company_name": "Acme Corp"
  },
  "reminder_schedule": {
    "id": 1,
    "name": "Default Schedule",
    "offsets": [
      {
        "day_offset": -7,
        "template_type": "before_due"
      }
    ]
  },
  "reminders_sent": [
    {
      "id": 1,
      "day_offset": -7,
      "template_type": "before_due",
      "sent_at": "2024-01-08T08:00:00.000000Z",
      "status": "sent"
    }
  ]
}
```

#### Update Invoice
```http
PUT /api/invoices/{id}
```

**Request Body:**
```json
{
  "client_id": 1,
  "reminder_schedule_id": 1,
  "invoice_number": "INV-2024-001",
  "invoice_date": "2024-01-15",
  "due_date": "2024-02-15",
  "amount": 1500.00,
  "currency": "EUR"
}
```

**Headers:**
```
Authorization: Bearer your-token-here
```

**Response:**
```json
{
  "id": 1,
  "client_id": 1,
  "reminder_schedule_id": 1,
  "invoice_number": "INV-2024-001",
  "invoice_date": "2024-01-15",
  "due_date": "2024-02-15",
  "amount": "1500.00",
  "currency": "EUR",
  "is_paid": false,
  "paid_at": null,
  "client": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com"
  },
  "reminder_schedule": {
    "id": 1,
    "name": "Default Schedule"
  }
}
```

#### Delete Invoice
```http
DELETE /api/invoices/{id}
```

**Headers:**
```
Authorization: Bearer your-token-here
```

**Response:**
```http
204 No Content
```

#### Mark Invoice as Paid
```http
PATCH /api/invoices/{id}/mark-paid
```

**Headers:**
```
Authorization: Bearer your-token-here
```

**Response:**
```json
{
  "id": 1,
  "invoice_number": "INV-2024-001",
  "invoice_date": "2024-01-15",
  "due_date": "2024-02-15",
  "amount": "1500.00",
  "currency": "EUR",
  "is_paid": true,
  "paid_at": "2024-01-20T10:30:00.000000Z"
}
```

### Clients

#### List Clients
```http
GET /api/clients
```

**Query Parameters:**
- `page` (optional): Page number (default: 1)
- `search` (optional): Search in client name or email

**Headers:**
```
Authorization: Bearer your-token-here
```

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "company_name": "Acme Corp",
      "language": "en",
      "created_at": "2024-01-01T00:00:00.000000Z"
    }
  ],
  "current_page": 1,
  "last_page": 1,
  "per_page": 15,
  "total": 1
}
```

#### Create Client
```http
POST /api/clients
```

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "company_name": "Acme Corp",
  "language": "en"
}
```

**Headers:**
```
Authorization: Bearer your-token-here
```

**Response:**
```json
{
  "id": 1,
  "name": "John Doe",
  "email": "john@example.com",
  "company_name": "Acme Corp",
  "language": "en",
  "created_at": "2024-01-01T00:00:00.000000Z"
}
```

#### Get Client
```http
GET /api/clients/{id}
```

**Headers:**
```
Authorization: Bearer your-token-here
```

**Response:**
```json
{
  "id": 1,
  "name": "John Doe",
  "email": "john@example.com",
  "company_name": "Acme Corp",
  "language": "en",
  "created_at": "2024-01-01T00:00:00.000000Z"
}
```

#### Update Client
```http
PUT /api/clients/{id}
```

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "company_name": "Acme Corp",
  "language": "en"
}
```

**Headers:**
```
Authorization: Bearer your-token-here
```

**Response:**
```json
{
  "id": 1,
  "name": "John Doe",
  "email": "john@example.com",
  "company_name": "Acme Corp",
  "language": "en",
  "created_at": "2024-01-01T00:00:00.000000Z"
}
```

#### Delete Client
```http
DELETE /api/clients/{id}
```

**Headers:**
```
Authorization: Bearer your-token-here
```

**Response:**
```http
204 No Content
```

### CSV Import

#### Validate CSV
```http
POST /api/import/validate
```

**Request Body:**
```
Content-Type: multipart/form-data

csv_file: [CSV file]
```

**Headers:**
```
Authorization: Bearer your-token-here
```

**Response:**
```json
{
  "valid": true,
  "errors": {},
  "preview": [
    {
      "client_name": "John Doe",
      "client_email": "john@example.com",
      "invoice_number": "INV-2024-001",
      "invoice_date": "2024-01-15",
      "due_date": "2024-02-15",
      "amount": "1500.00",
      "currency": "EUR",
      "row_errors": []
    }
  ],
  "total_rows": 1,
  "valid_rows": 1
}
```

#### Execute CSV Import
```http
POST /api/import/execute
```

**Request Body:**
```
Content-Type: multipart/form-data

csv_file: [CSV file]
```

**Headers:**
```
Authorization: Bearer your-token-here
```

**Response:**
```json
{
  "success": true,
  "imported_clients": 1,
  "imported_invoices": 1,
  "skipped_invoices": 0,
  "errors": {}
}
```

### Reminder Schedules

#### List Reminder Schedules
```http
GET /api/reminder-schedules
```

**Headers:**
```
Authorization: Bearer your-token-here
```

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "name": "Default Schedule",
      "is_default": true,
      "offsets": [
        {
          "id": 1,
          "day_offset": -7,
          "template_type": "before_due"
        },
        {
          "id": 2,
          "day_offset": 0,
          "template_type": "on_due"
        }
      ]
    }
  ]
}
```

#### Create Reminder Schedule
```http
POST /api/reminder-schedules
```

**Request Body:**
```json
{
  "name": "Custom Schedule",
  "is_default": false,
  "offsets": [
    {
      "day_offset": -7,
      "template_type": "before_due"
    },
    {
      "day_offset": 0,
      "template_type": "on_due"
    },
    {
      "day_offset": 7,
      "template_type": "overdue"
    }
  ]
}
```

**Headers:**
```
Authorization: Bearer your-token-here
```

**Response:**
```json
{
  "id": 2,
  "name": "Custom Schedule",
  "is_default": false,
  "offsets": [
    {
      "id": 3,
      "day_offset": -7,
      "template_type": "before_due"
    },
    {
      "id": 4,
      "day_offset": 0,
      "template_type": "on_due"
    },
    {
      "id": 5,
      "day_offset": 7,
      "template_type": "overdue"
    }
  ]
}
```

### Email Templates

#### List Email Templates
```http
GET /api/email-templates
```

**Query Parameters:**
- `language` (optional): Filter by language (en/de)

**Headers:**
```
Authorization: Bearer your-token-here
```

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "language": "en",
      "template_type": "before_due",
      "subject": "Payment Reminder: Invoice {{invoice_number}}",
      "body": "Dear {{client_name}},\n\nThis is a reminder that payment for invoice {{invoice_number}} is due on {{due_date}}.\n\nAmount: {{amount}} {{currency}}\n\nThank you for your business!",
      "created_at": "2024-01-01T00:00:00.000000Z"
    }
  ]
}
```

#### Create Email Template
```http
POST /api/email-templates
```

**Request Body:**
```json
{
  "language": "en",
  "template_type": "before_due",
  "subject": "Payment Reminder: Invoice {{invoice_number}}",
  "body": "Dear {{client_name}},\n\nThis is a reminder that payment for invoice {{invoice_number}} is due on {{due_date}}.\n\nAmount: {{amount}} {{currency}}\n\nThank you for your business!"
}
```

**Headers:**
```
Authorization: Bearer your-token-here
```

**Response:**
```json
{
  "id": 1,
  "language": "en",
  "template_type": "before_due",
  "subject": "Payment Reminder: Invoice {{invoice_number}}",
  "body": "Dear {{client_name}},\n\nThis is a reminder that payment for invoice {{invoice_number}} is due on {{due_date}}.\n\nAmount: {{amount}} {{currency}}\n\nThank you for your business!",
  "created_at": "2024-01-01T00:00:00.000000Z"
}
```

#### Preview Email Template
```http
POST /api/email-templates/preview
```

**Request Body:**
```json
{
  "language": "en",
  "template_type": "before_due",
  "subject": "Payment Reminder: Invoice {{invoice_number}}",
  "body": "Dear {{client_name}},\n\nThis is a reminder that payment for invoice {{invoice_number}} is due on {{due_date}}.\n\nAmount: {{amount}} {{currency}}\n\nThank you for your business!"
}
```

**Headers:**
```
Authorization: Bearer your-token-here
```

**Response:**
```json
{
  "subject": "Payment Reminder: Invoice INV-2024-001",
  "body": "Dear John Doe,\n\nThis is a reminder that payment for invoice INV-2024-001 is due on 2024-02-15.\n\nAmount: 1,500.00 EUR\n\nThank you for your business!"
}
```

### SMTP Settings

#### Get SMTP Settings
```http
GET /api/smtp-settings
```

**Headers:**
```
Authorization: Bearer your-token-here
```

**Response:**
```json
{
  "smtp_host": "smtp.gmail.com",
  "smtp_port": 587,
  "smtp_username": "user@gmail.com",
  "smtp_encryption": "tls"
}
```

#### Update SMTP Settings
```http
POST /api/smtp-settings
```

**Request Body:**
```json
{
  "smtp_host": "smtp.gmail.com",
  "smtp_port": 587,
  "smtp_username": "user@gmail.com",
  "smtp_password": "password123",
  "smtp_encryption": "tls"
}
```

**Headers:**
```
Authorization: Bearer your-token-here
```

**Response:**
```json
{
  "message": "SMTP settings updated successfully",
  "smtp_host": "smtp.gmail.com",
  "smtp_port": 587,
  "smtp_username": "user@gmail.com",
  "smtp_encryption": "tls"
}
```

#### Test SMTP Settings
```http
POST /api/smtp-settings/test
```

**Request Body:**
```json
{
  "smtp_host": "smtp.gmail.com",
  "smtp_port": 587,
  "smtp_username": "user@gmail.com",
  "smtp_password": "password123",
  "smtp_encryption": "tls"
}
```

**Headers:**
```
Authorization: Bearer your-token-here
```

**Response:**
```json
{
  "message": "Test email sent successfully!",
  "status": "success"
}
```

### Audit Logs

#### List Audit Logs
```http
GET /api/audit-logs
```

**Query Parameters:**
- `page` (optional): Page number (default: 1)
- `action` (optional): Filter by action
- `loggable_type` (optional): Filter by loggable type
- `date_from` (optional): Filter from date (YYYY-MM-DD)
- `date_to` (optional): Filter to date (YYYY-MM-DD)

**Headers:**
```
Authorization: Bearer your-token-here
```

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "action": "email_sent",
      "loggable_type": "invoice",
      "loggable_id": 1,
      "metadata": {
        "day_offset": -7,
        "template_type": "before_due",
        "email_to": "john@example.com"
      },
      "created_at": "2024-01-01T00:00:00.000000Z"
    }
  ]
}
```

## Error Codes

| Code | Description |
|------|-------------|
| 400 | Bad Request - Invalid request data |
| 401 | Unauthorized - Invalid or missing token |
| 403 | Forbidden - Insufficient permissions |
| 404 | Not Found - Resource not found |
| 422 | Unprocessable Entity - Validation errors |
| 500 | Internal Server Error - Server error |

## Rate Limiting

API requests are rate limited to prevent abuse:

- **Authentication endpoints**: 5 requests per minute
- **Other endpoints**: 60 requests per minute

Rate limit headers are included in responses:

```
X-RateLimit-Limit: 60
X-RateLimit-Remaining: 59
X-RateLimit-Reset: 1640995200
```

## Webhooks

Currently, InvoiceRemindr does not support webhooks. This feature may be added in future versions.

## SDKs

Currently, there are no official SDKs available. The API is designed to be simple and can be used with any HTTP client.

## Support

For API support:

1. Check the error messages in responses
2. Verify your authentication token
3. Ensure request format matches documentation
4. Check rate limiting headers
5. Open an issue in the GitHub repository
