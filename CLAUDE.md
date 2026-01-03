# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

InvoiceRemindr is a Laravel + Vue.js SaaS application for automated payment reminders. It works independently of existing invoicing systems and allows freelancers/small businesses to manage open invoices via web interface or CSV upload.

**Tech Stack:**
- Backend: Laravel 11 + Sanctum API authentication
- Frontend: Vue 3 (Composition API) + Vite + Tailwind CSS
- Database: PostgreSQL
- Queue: Redis for background jobs
- Development: Laravel Sail (Docker)
- Payments: Stripe subscriptions

## Development Environment Setup

### Starting the Application

```bash
# Start all services (from invoiceremindr/ directory)
./vendor/bin/sail up -d

# Install backend dependencies
./vendor/bin/sail composer install

# Run migrations and seeders
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan db:seed

# Start frontend dev server (from invoiceremindr/frontend/)
cd frontend
npm install
npm run dev
```

**Access Points:**
- Frontend: http://localhost:5173
- Backend API: http://localhost:8000
- Mailpit (email testing): http://localhost:8025

**Default Login:** test@example.com / password

### Common Commands

```bash
# Backend (Laravel) - run from invoiceremindr/
./vendor/bin/sail artisan test              # Run all tests
./vendor/bin/sail artisan test --filter=TestName  # Run specific test
./vendor/bin/sail artisan queue:work        # Start queue worker
./vendor/bin/sail artisan reminders:send    # Manually trigger reminder scheduler
./vendor/bin/sail artisan config:clear      # Clear config cache
./vendor/bin/sail artisan migrate:fresh --seed  # Reset database

# Frontend (Vue) - run from invoiceremindr/frontend/
npm run dev           # Start dev server
npm run build         # Production build
npm run test:unit     # Run Vitest tests
npm run lint          # Lint and fix code
npm run type-check    # Run TypeScript type checking
```

## Architecture Overview

### Backend Architecture

**Service-Oriented Pattern:** Business logic is encapsulated in service classes, not controllers.

**Key Services:**
- `CsvImportService` - CSV file validation and import logic
- `PaymentService` - Payment record management
- `StripeService` - Wrapper around Stripe PHP SDK (customer, subscription, payment method management)
- `SubscriptionService` - Subscription business logic (create, update, cancel, resume)
- `TemplateRendererService` - Email template rendering with placeholders

**Background Jobs:**
- `SendReminderEmailJob` - Sends individual reminder emails (queued by scheduler)
- `ProcessStripeWebhook` - Handles Stripe webhook events asynchronously

**Scheduler Command:**
- `reminders:send` - Daily command (run via cron) that processes unpaid invoices and queues reminder emails based on:
  - User timezone (converts due dates to user's local timezone)
  - Reminder schedule offsets (days before/on/after due date)
  - Already-sent reminders (prevents duplicates)
  - Weekend skipping logic (optionally queues missed weekend reminders on Monday)
  - Per-offset send times (e.g., send 7-day reminder at 09:00, 3-day at 14:00)

**Important:** The scheduler respects user timezones - a reminder scheduled for "7 days before due date at 09:00" will send at 09:00 in the user's configured timezone.

### Frontend Architecture

**Pinia Stores (State Management):**
- `auth.js` - User authentication state and API calls
- `invoices.js` - Invoice CRUD operations and filtering
- `clients.js` - Client management
- `dashboard.js` - Dashboard statistics and activity feed
- `emailTemplates.js` - Email template management
- `reminderSchedules.js` - Reminder schedule configuration
- `smtpSettings.js` - SMTP configuration
- `subscription.js` - Stripe subscription management
- `notifications.js` - Toast notifications
- `imports.js` - CSV import wizard state

**Component Organization:**
- `components/auth/` - Login, registration, password reset
- `components/invoice/` - Invoice cards, lists, forms, filters
- `components/client/` - Client cards and forms
- `components/dashboard/` - Stats grids, activity feed, alerts
- `components/template/` - Email template editor and preview
- `components/schedule/` - Reminder schedule configuration
- `components/subscription/` - Stripe checkout, billing info, usage stats
- `components/import/` - Multi-step CSV import wizard
- `components/settings/` - User settings, SMTP config, account management

**Router Guards:** Authentication checks in `router/index.js` redirect unauthenticated users to login.

### Stripe Integration

InvoiceRemindr uses Stripe for subscription management with a comprehensive implementation:

**Backend Components:**
- `StripeService` - API wrapper (customer creation, subscription lifecycle, payment methods, billing portal)
- `SubscriptionController` - API endpoints for plan selection, subscription CRUD
- `PaymentMethodController` - Manage saved payment methods
- `BillingController` - Payment history, upcoming invoice preview, Customer Portal access
- `WebhookController` - Handles Stripe webhooks (subscription updates, payment success/failure)

**Frontend Components:**
- `stripeService.js` - Stripe.js integration (Elements, payment method creation, 3D Secure confirmation)
- `CheckoutForm.vue` - Stripe Elements integration for card input
- `SubscriptionPlans.vue` - Plan selection UI
- `SubscriptionStatus.vue` - Current subscription display

**Database Schema:**
- `plans` table - Synced with Stripe Products/Prices (includes `stripe_price_id`, `stripe_product_id`)
- `subscriptions` table - Links to `stripe_subscription_id`, tracks status and dates
- `payments` table - Records all transactions with `stripe_payment_intent_id`
- `users.stripe_customer_id` - Links user to Stripe Customer

**Payment Flow:**
1. User selects plan and enters card → Stripe.js creates payment method
2. Frontend sends payment method ID to backend
3. Backend creates/retrieves Stripe customer, attaches payment method, creates subscription
4. Backend returns subscription + client secret (for 3D Secure if needed)
5. Frontend handles 3D Secure confirmation if `requires_action` is true
6. Webhooks sync subscription status and record payments

**Important:** Always verify webhook signatures using `Webhook::constructEvent()` to prevent unauthorized updates.

## Email Reminder System

**How Reminders Work:**

1. **Reminder Schedules** define when to send emails relative to due date:
   - Negative offset = days before due date (e.g., -7 = 7 days before)
   - Zero offset = on due date
   - Positive offset = days overdue (e.g., +14 = 14 days overdue)

2. **Template Types** correspond to reminder timing:
   - `before_due` - Sent before due date
   - `on_due` - Sent on due date
   - `overdue` - Sent after due date

3. **Email Templates** support placeholders:
   - `{{invoice_number}}`, `{{amount}}`, `{{currency}}`, `{{due_date}}`, `{{client_name}}`

4. **Multi-language Support:** Templates can be created in English (`en`) or German (`de`), matched to client's language preference.

5. **Execution Flow:**
   - Cron job runs `reminders:send` daily (typically at 8:00 AM)
   - Command iterates unpaid invoices, calculates day offset in user's timezone
   - Checks if reminder already sent for this offset (prevents duplicates)
   - Verifies offset exists in invoice's reminder schedule
   - Checks if current time has passed the offset's send time
   - Dispatches `SendReminderEmailJob` to queue for async sending

## CSV Import

**Expected CSV Format:**
```csv
client_name,client_email,invoice_number,invoice_date,due_date,amount,currency
John Doe,john@example.com,INV-2024-001,2024-01-01,2024-01-31,1500.00,USD
```

**Import Process:**
1. Frontend wizard: Upload → Validate → Preview → Execute
2. `ImportController::validate()` - Validates CSV structure and data
3. `ImportController::execute()` - Creates/updates clients and invoices
4. `CsvImportService` handles parsing, validation, and database operations

## API Structure

All API endpoints are in `routes/api.php` under `/api` prefix.

**Authentication:** Laravel Sanctum token-based auth. Include `Authorization: Bearer {token}` header.

**Controllers Location:** `app/Http/Controllers/Api/`

**Key Endpoints:**
- Authentication: `/api/register`, `/api/login`, `/api/logout`, `/api/user`
- Invoices: `/api/invoices` (CRUD + filtering, mark paid)
- Clients: `/api/clients` (CRUD + search)
- Email Templates: `/api/email-templates` (CRUD + preview)
- Reminder Schedules: `/api/reminder-schedules` (CRUD)
- SMTP Settings: `/api/smtp-settings` (get/update/test)
- CSV Import: `/api/import/validate`, `/api/import/execute`
- Subscriptions: `/api/subscriptions/*` (plans, current, create, update, cancel, resume)
- Billing: `/api/billing/*` (history, upcoming, portal)
- Webhooks: `/api/webhooks/stripe` (Stripe webhook endpoint)

**Response Format:**
- Success: `{ "data": {...}, "message": "..." }`
- Paginated: `{ "data": [...], "current_page": 1, "last_page": 10, ... }`
- Error: `{ "message": "...", "errors": { "field": ["..."] } }`

## Database Conventions

- PostgreSQL-specific features used (avoid SQLite for tests - 2 tests fail due to ILIKE operator)
- Soft deletes implemented on key models
- Timestamps on all tables
- Foreign keys with proper cascading
- User timezone stored in `users.timezone` (used for reminder scheduling)

## Testing

**Backend Tests:**
- Location: `tests/Feature/` and `tests/Unit/`
- Run: `./vendor/bin/sail artisan test`
- Current status: 65 passed, 2 failed (SQLite/PostgreSQL compatibility)
- Coverage: API endpoints, services, jobs, and models

**Frontend Tests:**
- Location: `frontend/src/**/*.spec.js`
- Run: `npm run test:unit` (from frontend/)
- Framework: Vitest + Vue Test Utils
- Current status: 308 passed, 33 failed (minor mocking issues)
- Coverage: Components, stores, services, router

## Subscription Limits

Free tier: 5 unpaid invoices maximum. Premium plans have higher/unlimited limits defined in `plans` table (`invoice_limit` column, -1 = unlimited).

**Enforcement:** Controllers check unpaid invoice count before allowing new invoice creation.

## Key Files to Know

**Backend:**
- `routes/api.php` - All API endpoint definitions
- `app/Services/` - Business logic (Stripe, subscriptions, payments, CSV import, template rendering)
- `app/Jobs/SendReminderEmailJob.php` - Email sending logic
- `app/Console/Commands/SendReminders.php` - Scheduler logic with timezone handling
- `config/stripe.php` - Stripe configuration
- `database/migrations/` - Database schema history

**Frontend:**
- `frontend/src/router/index.js` - Route definitions and auth guards
- `frontend/src/stores/` - Pinia state management
- `frontend/src/services/api.js` - Axios API client
- `frontend/src/services/stripeService.js` - Stripe.js integration
- `frontend/src/App.vue` - Root component with layout

## Environment Variables

**Backend (.env in invoiceremindr/):**
- Database: `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- Redis: `REDIS_HOST`, `REDIS_PASSWORD`, `REDIS_PORT`
- Mail: `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_ENCRYPTION`, `MAIL_FROM_ADDRESS`
- Stripe: `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_TOLERANCE`
- App: `APP_URL`, `APP_ENV`, `APP_DEBUG`

**Frontend (.env in invoiceremindr/frontend/):**
- `VITE_STRIPE_PUBLISHABLE_KEY` - Stripe publishable key (NEVER use secret key in frontend)
- `VITE_API_URL` - Backend API URL (default: http://localhost:8000)

## Common Patterns

**Adding a New API Endpoint:**
1. Create controller method in `app/Http/Controllers/Api/`
2. Add route in `routes/api.php` with `auth:sanctum` middleware
3. Create/update service class in `app/Services/` if business logic is complex
4. Add corresponding method to frontend Pinia store
5. Update frontend components to call store method

**Adding a New Email Template Type:**
1. Update `template_type` validation in `EmailTemplateController`
2. Create template records via seeders or admin UI
3. Update `SendReminderEmailJob` if custom rendering logic needed

**Modifying Reminder Schedule Logic:**
1. Update `SendReminders` command for new offset calculations
2. Update `ReminderScheduleController` for new validation rules
3. Update frontend `reminderSchedules.js` store and components

## Documentation

Detailed documentation in `docs/`:
- `API.md` - Complete API endpoint reference
- `STRIPE_INTEGRATION.md` - Comprehensive Stripe implementation guide
- `CSV_FORMAT.md` - CSV import format specification
- `EMAIL_VERIFICATION.md` - Email verification flow
- `XDEBUG_SETUP.md` - Debugging setup for Laravel Sail
