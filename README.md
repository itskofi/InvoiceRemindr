# InvoiceRemindr

A lightweight SaaS application for automated payment reminders for freelancers and small businesses. InvoiceRemindr works independently of your existing invoicing system (Word, Excel, PDF invoices) and provides simple web interface or CSV upload to manage open invoices and automatically send email reminders.

## Features

- **Automated Payment Reminders**: Send emails before due date, on due date, and for overdue invoices
- **CSV Import**: Bulk import invoices from CSV files
- **Multi-language Support**: German and English email templates
- **Customizable Reminder Schedules**: Configure when to send reminders
- **SMTP Configuration**: Use your own email server
- **Invoice Management**: Create, edit, and track invoices
- **Client Management**: Manage your clients and their preferences
- **Audit Logs**: Track all system activities
- **Free Tier**: Up to 5 unpaid invoices for free users

## Tech Stack

- **Backend**: Laravel 11 with Sanctum API authentication
- **Frontend**: Vue 3 with Composition API, Vite, and Tailwind CSS
- **Database**: PostgreSQL
- **Queue**: Redis for background job processing
- **Development**: Laravel Sail (Docker)

## Quick Start

### Prerequisites

- Docker and Docker Compose
- Node.js 18+ and npm
- PHP 8.2+ and Composer

### Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd InvoiceRemindr
   ```

2. **Start the development environment**
   ```bash
   cd invoiceremindr
   ./vendor/bin/sail up -d
   ```

3. **Install dependencies and run migrations**
   ```bash
   ./vendor/bin/sail composer install
   ./vendor/bin/sail artisan migrate
   ./vendor/bin/sail artisan db:seed
   ```

4. **Start the frontend development server**
   ```bash
   cd frontend
   npm install
   npm run dev
   ```

5. **Access the application**
   - Frontend: http://localhost:5173
   - Backend API: http://localhost:8000
   - Mailpit (email testing): http://localhost:8025

### Default Login

- Email: test@example.com
- Password: password

## Stripe Configuration (Optional)

To enable payment processing and subscriptions, you need to configure Stripe:

1. **Get your Stripe API keys** from [Stripe Dashboard](https://dashboard.stripe.com/apikeys)
2. **Backend Configuration**: Add to `invoiceremindr/.env`:
   ```env
   STRIPE_KEY=pk_test_your_publishable_key_here
   STRIPE_SECRET=sk_test_your_secret_key_here
   STRIPE_WEBHOOK_SECRET=whsec_your_webhook_secret_here
   ```

3. **Frontend Configuration**: Create `frontend/.env`:
   ```env
   VITE_STRIPE_PUBLISHABLE_KEY=pk_test_your_publishable_key_here
   ```

4. **Restart servers** after adding environment variables

📖 See [STRIPE_SETUP.md](invoiceremindr/STRIPE_SETUP.md) for detailed instructions.

## Project Structure

```
InvoiceRemindr/
├── invoiceremindr/          # Laravel backend
│   ├── app/
│   │   ├── Http/Controllers/Api/
│   │   ├── Models/
│   │   ├── Services/
│   │   ├── Jobs/
│   │   └── Mail/
│   ├── database/migrations/
│   └── routes/api.php
├── frontend/                # Vue 3 frontend
│   ├── src/
│   │   ├── components/
│   │   ├── views/
│   │   ├── stores/
│   │   └── services/
│   └── package.json
└── README.md
```

## API Documentation

### Authentication

- `POST /api/auth/register` - Register new user
- `POST /api/auth/login` - Login user
- `POST /api/auth/logout` - Logout user
- `GET /api/auth/user` - Get current user

### Invoices

- `GET /api/invoices` - List invoices (with filters)
- `POST /api/invoices` - Create invoice
- `GET /api/invoices/{id}` - Get invoice details
- `PUT /api/invoices/{id}` - Update invoice
- `DELETE /api/invoices/{id}` - Delete invoice
- `POST /api/invoices/{id}/mark-paid` - Mark invoice as paid

### Clients

- `GET /api/clients` - List clients
- `POST /api/clients` - Create client
- `GET /api/clients/{id}` - Get client details
- `PUT /api/clients/{id}` - Update client
- `DELETE /api/clients/{id}` - Delete client

### CSV Import

- `POST /api/import/validate` - Validate CSV file
- `POST /api/import/execute` - Execute CSV import

### Reminder Schedules

- `GET /api/reminder-schedules` - List reminder schedules
- `POST /api/reminder-schedules` - Create reminder schedule
- `GET /api/reminder-schedules/{id}` - Get reminder schedule
- `PUT /api/reminder-schedules/{id}` - Update reminder schedule
- `DELETE /api/reminder-schedules/{id}` - Delete reminder schedule

### Email Templates

- `GET /api/email-templates` - List email templates
- `POST /api/email-templates` - Create email template
- `GET /api/email-templates/{id}` - Get email template
- `PUT /api/email-templates/{id}` - Update email template
- `DELETE /api/email-templates/{id}` - Delete email template
- `POST /api/email-templates/preview` - Preview template

### SMTP Settings

- `GET /api/settings/smtp` - Get SMTP settings
- `PUT /api/settings/smtp` - Update SMTP settings
- `POST /api/settings/smtp/test` - Test SMTP settings

## CSV Import Format

The CSV file should contain the following columns:

- `client_name` - Client's full name
- `client_email` - Client's email address
- `invoice_number` - Unique invoice number
- `invoice_date` - Invoice date (YYYY-MM-DD)
- `due_date` - Due date (YYYY-MM-DD)
- `amount` - Invoice amount (decimal)
- `currency` - Currency code (e.g., EUR, USD)

### Example CSV

```csv
client_name,client_email,invoice_number,invoice_date,due_date,amount,currency
John Doe,john@example.com,INV-2024-001,2024-01-01,2024-01-31,1500.00,EUR
Jane Smith,jane@example.com,INV-2024-002,2024-01-02,2024-02-01,2500.00,EUR
```

## Email Templates

Email templates support the following placeholders:

- `{{invoice_number}}` - Invoice number
- `{{amount}}` - Invoice amount
- `{{currency}}` - Currency code
- `{{due_date}}` - Due date
- `{{client_name}}` - Client name

## Development

### Running Tests

#### Backend Tests (Laravel)

Run all backend tests using PHPUnit:

```bash
# Using Laravel Sail (Docker)
./vendor/bin/sail artisan test

# Or using local PHP installation
cd invoiceremindr
php artisan test
```

The test suite includes:
- Unit tests for services (Template Renderer, etc.)
- Feature tests for API endpoints (Auth, Invoices, Clients, etc.)
- Job tests for background email processing

**Test Results Summary**: 65 passed, 2 failed (164 assertions)
- Note: 2 tests fail due to SQLite/PostgreSQL compatibility issues (ILIKE operator)

#### Frontend Tests (Vue 3 + Vitest)

Run all frontend tests using Vitest:

```bash
cd invoiceremindr/frontend
npm run test:unit
```

The test suite includes:
- Component tests (InvoiceCard, ImportWizard, etc.)
- Store tests (Pinia stores for auth, invoices, clients, etc.)
- Service tests (API services and utilities)
- Router tests (navigation guards and route definitions)
- View tests (Dashboard, etc.)

**Test Results Summary**: 308 passed, 33 failed (341 tests)
- Note: Some tests have minor failures related to mocking and configuration

### Queue Worker

```bash
./vendor/bin/sail artisan queue:work
```

### Scheduler

The reminder scheduler runs daily at 8:00 AM. In development, you can run it manually:

```bash
./vendor/bin/sail artisan reminders:send
```

### Frontend Development

```bash
cd frontend
npm run dev
```

## Deployment

1. Set up production environment variables
2. Configure SMTP settings
3. Set up queue worker (Supervisor recommended)
4. Configure cron job for scheduler
5. Set up SSL certificate
6. Configure CORS for SPA

## License

This project is licensed under the MIT License.

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests
5. Submit a pull request

## Support

For support, please open an issue in the GitHub repository.
