# 🧪 InvoiceRemindr Test Plan

## Document Overview

**Project:** InvoiceRemindr  
**Version:** 1.0  
**Date:** October 27, 2025  
**Status:** Draft

This document outlines the comprehensive testing strategy for all main features of the InvoiceRemindr application, based on the Product Requirements Document (PRD).

---

## 1. Test Strategy Overview

### Testing Levels
- **Unit Tests**: Test individual components, services, and models in isolation
- **Feature Tests**: Test API endpoints and business workflows end-to-end
- **Integration Tests**: Test interactions between multiple components
- **Manual Tests**: UI/UX validation and exploratory testing

### Test Coverage Goals
- **Unit Tests**: 80%+ coverage for services and critical business logic
- **Feature Tests**: 100% coverage for all API endpoints
- **Critical Path**: 100% coverage for reminder workflow, CSV import, and email sending

---

## 2. Feature Test Matrix

### 2.1 CSV Import Feature

| Test Case ID | Test Name | Description | Type | Priority | Status |
|--------------|-----------|-------------|------|----------|--------|
| CSV-001 | Valid CSV Import | Import valid CSV with all required columns | Feature | Critical | ✅ Exists |
| CSV-002 | Import with Missing Columns | CSV missing required columns should fail | Feature | High | ✅ Exists |
| CSV-003 | Import with Invalid Email | CSV with invalid email format should fail validation | Feature | High | ✅ Exists |
| CSV-004 | Import with Invalid Date | CSV with invalid date format should fail validation | Feature | High | ✅ Exists |
| CSV-005 | Import with Negative Amount | CSV with negative/zero amount should fail validation | Feature | High | ✅ Exists |
| CSV-007 | Duplicate Invoice Number | Import with existing invoice number should skip | Feature | High | ✅ Exists |
| CSV-008 | Import Creates New Clients | New clients should be created from CSV | Feature | High | ✅ Exists |
| CSV-009 | Import Reuses Existing Clients | Existing clients should be reused by email | Feature | High | ✅ Exists |
| CSV-012 | HTML File Upload | HTML file upload should be rejected | Feature | High | ✅ Exists |

---

### 2.2 Reminder Scheduler Feature

| Test Case ID | Test Name | Description | Type | Priority | Status |
|--------------|-----------|-------------|------|----------|--------|
| REM-001 | Send Reminder Before Due Date | Reminder at T-7 days | Feature | Critical | ✅ Exists |
| REM-002 | Send Reminder On Due Date | Reminder at T0 (due date) | Feature | Critical | ✅ Exists |
| REM-003 | Send Reminder After Due Date | Reminder at T+7, T+14, T+21 (overdue) | Feature | Critical | ✅ Exists |
| REM-004 | Idempotency Check | Same reminder should not be sent twice | Feature | Critical | ✅ Exists |
| REM-005 | Paid Invoice No Reminder | Paid invoices should not receive reminders | Feature | Critical | ✅ Exists |
| REM-006 | User Timezone Support | Reminders sent at correct time in user's timezone | Feature | High | ✅ Exists |
| REM-007 | Schedule Time Window | Reminders sent within 2-minute window of configured time | Feature | High | ✅ Exists |
| REM-008 | Default Reminder Schedule | Use user's default schedule when invoice has none | Feature | High | ✅ Exists |
| REM-009 | Invoice-Specific Schedule | Override with invoice-specific schedule | Feature | High | ✅ Exists |
| REM-012 | Template Type Selection | Correct template type (before_due/on_due/overdue) | Feature | High | ✅ Exists |
| REM-014 | Queue Integration | Reminders dispatched to queue correctly | Feature | High | ✅ Exists |

---

### 2.3 Email Sending & Queue Job Feature

| Test Case ID | Test Name | Description | Type | Priority | Status |
|--------------|-----------|-------------|------|----------|--------|
| EMAIL-001 | Send Email Successfully | Email sent with rendered template | Feature | Critical | ✅ Exists |
| EMAIL-002 | Email Failure Handling | Failed email should be logged and retried | Feature | Critical | ✅ Exists |
| EMAIL-003 | SMTP Configuration | User's SMTP settings used correctly | Feature | Critical | ✅ Exists |
| EMAIL-004 | Template Rendering | Placeholders replaced with correct data | Feature | Critical | ✅ Exists |
| EMAIL-005 | Create Reminder Sent Record | InvoiceReminderSent created on success | Feature | High | ✅ Exists |
| EMAIL-008 | Job Retry Logic | Failed job retries 3 times with backoff | Feature | High | ✅ Exists |
| EMAIL-009 | Idempotency in Job | Job checks for existing reminder before sending | Feature | Critical | ✅ Exists |
| EMAIL-010 | Manual Reminder Send | Manual reminders bypass idempotency check | Feature | High | ✅ Exists |
| EMAIL-011 | Test Email Send | Test emails don't create database records | Feature | High | ✅ Exists |
| EMAIL-012 | Multi-language Support | Correct language template selected | Feature | High | ✅ Exists |
| EMAIL-013 | Language Fallback | English fallback when client language template missing | Feature | High | ✅ Exists |
| EMAIL-015 | From Address Configuration | Email sent from user's configured address | Feature | High | ✅ Exists |
| EMAIL-017 | Missing SMTP Settings | Job fails gracefully when SMTP not configured | Feature | High | ✅ Exists |
| EMAIL-018 | Missing Email Template | Job fails when no template found | Feature | High | 🔄 Needed |

---

### 2.4 API Endpoints

#### 2.4.1 Authentication

| Test Case ID | Test Name | Description | Type | Priority | Status |
|--------------|-----------|-------------|------|----------|--------|
| AUTH-001 | User Registration | Register new user with valid data | Feature | Critical | ✅ Exists |
| AUTH-002 | User Login | Login with valid credentials | Feature | Critical | ✅ Exists |
| AUTH-003 | User Logout | Logout and invalidate token | Feature | Critical | ✅ Exists |
| AUTH-004 | Invalid Login | Failed login with wrong credentials | Feature | High | ✅ Exists |
| AUTH-005 | Duplicate Registration | Prevent duplicate email registration | Feature | High | 🔄 Needed |
| AUTH-006 | Token Validation | Protected routes require valid token | Feature | Critical | ✅ Exists |
| AUTH-007 | Password Reset Flow | Request and complete password reset | Feature | High | 🔄 Needed |

#### 2.4.2 Invoice Management

| Test Case ID | Test Name | Description | Type | Priority | Status |
|--------------|-----------|-------------|------|----------|--------|
| INV-001 | Create Invoice | Create new invoice with valid data | Feature | Critical | ✅ Exists |
| INV-002 | List Invoices | Get paginated list of user's invoices | Feature | Critical | ✅ Exists |
| INV-003 | Get Invoice Details | Get single invoice by ID | Feature | High | ✅ Exists |
| INV-004 | Update Invoice | Update invoice data | Feature | High | ✅ Exists |
| INV-005 | Delete Invoice | Delete invoice | Feature | High | ✅ Exists |
| INV-006 | Mark Invoice as Paid | Set is_paid = true, record paid_at | Feature | Critical | ✅ Exists |
| INV-007 | Filter Overdue Invoices | Get invoices past due_date | Feature | High | 🔄 Needed |
| INV-009 | Invoice Validation | Validate amount, dates, currency | Feature | High | ✅ Exists |
| INV-010 | Authorization Check | Users can only access their own invoices | Feature | Critical | ✅ Exists |

#### 2.4.3 Client Management

| Test Case ID | Test Name | Description | Type | Priority | Status |
|--------------|-----------|-------------|------|----------|--------|
| CLI-001 | Create Client | Create new client with valid data | Feature | Critical | 🔄 Needed |
| CLI-002 | List Clients | Get paginated list of user's clients | Feature | High | 🔄 Needed |
| CLI-003 | Get Client Details | Get single client with invoices | Feature | High | 🔄 Needed |
| CLI-004 | Update Client | Update client information | Feature | High | 🔄 Needed |
| CLI-006 | Client Language Setting | Set and update client language preference | Feature | High | 🔄 Needed |
| CLI-007 | Duplicate Email Check | Prevent duplicate client emails per user | Feature | High | 🔄 Needed |
| CLI-008 | Authorization Check | Users can only access their own clients | Feature | Critical | 🔄 Needed |

#### 2.4.4 Reminder Schedule Management

| Test Case ID | Test Name | Description | Type | Priority | Status |
|--------------|-----------|-------------|------|----------|--------|
| SCH-001 | Create Reminder Schedule | Create schedule with offsets | Feature | Critical | 🔄 Needed |
| SCH-002 | List Reminder Schedules | Get user's schedules | Feature | High | 🔄 Needed |
| SCH-003 | Update Reminder Schedule | Modify schedule and offsets | Feature | High | 🔄 Needed |
| SCH-005 | Set Default Schedule | Mark schedule as default, unmark others | Feature | High | 🔄 Needed |
| SCH-006 | Create Schedule Offsets | Add day offsets with send times | Feature | Critical | 🔄 Needed |
| SCH-007 | Validate Offset Data | Validate day_offset, send_time, template_type | Feature | High | 🔄 Needed |
| SCH-008 | Authorization Check | Users can only access their own schedules | Feature | Critical | 🔄 Needed |

#### 2.4.5 Email Template Management

| Test Case ID | Test Name | Description | Type | Priority | Status |
|--------------|-----------|-------------|------|----------|--------|
| TMP-001 | Create Email Template | Create custom template | Feature | High | 🔄 Needed |
| TMP-003 | Update Email Template | Modify template subject/body | Feature | High | 🔄 Needed |
| TMP-005 | Template Validation | Validate template syntax on save | Feature | High | 🔄 Needed |
| TMP-006 | Multi-language Templates | Support DE/EN language variants | Feature | High | 🔄 Needed |
| TMP-008 | System Template Protection | Prevent modification of system templates | Feature | High | 🔄 Needed |

#### 2.4.6 SMTP Settings

| Test Case ID | Test Name | Description | Type | Priority | Status |
|--------------|-----------|-------------|------|----------|--------|
| SMTP-001 | Save SMTP Settings | Store encrypted SMTP credentials | Feature | Critical | 🔄 Needed |
| SMTP-002 | Get SMTP Settings | Retrieve user's SMTP configuration | Feature | High | 🔄 Needed |
| SMTP-003 | Test SMTP Connection | Send test email to verify settings | Feature | Critical | 🔄 Needed |
| SMTP-004 | Update SMTP Settings | Modify existing SMTP configuration | Feature | High | 🔄 Needed |
| SMTP-005 | SMTP Encryption Options | Support TLS, SSL, none | Feature | High | 🔄 Needed |
| SMTP-006 | Password Encryption | SMTP password stored encrypted | Feature | Critical | 🔄 Needed |
| SMTP-007 | Invalid SMTP Config | Handle connection errors gracefully | Feature | High | 🔄 Needed |

#### 2.4.7 Dashboard & Metrics

| Test Case ID | Test Name | Description | Type | Priority | Status |
|--------------|-----------|-------------|------|----------|--------|
| DASH-001 | Get Dashboard Stats | Return counts for overdue/upcoming/paid | Feature | High | 🔄 Needed |
| DASH-002 | Total Outstanding Amount | Sum of unpaid invoice amounts | Feature | High | 🔄 Needed |

---

## 3. Test Data Requirements

### 3.1 User Test Data
- **Standard User**: Complete profile with SMTP configured
- **User Without SMTP**: User missing SMTP settings
- **User with Custom Templates**: User with custom DE/EN templates
- **User with Multiple Schedules**: User with 2+ reminder schedules

### 3.2 Invoice Test Data
- **Overdue Invoice**: Due date in the past, unpaid
- **Due Today Invoice**: Due date is today, unpaid
- **Upcoming Invoice**: Due date in 3 days, unpaid
- **Paid Invoice**: Marked as paid with paid_at timestamp
- **Invoice with Reminders**: Invoice with reminder history

### 3.3 CSV Test Data
- **Valid CSV**: All fields correct, 10 rows
- **Invalid CSV**: Various validation errors
- **Large CSV**: 1000+ rows for performance testing
- **UTF-8 CSV**: Special characters (ü, ö, ä, é, etc.)
- **Duplicate CSV**: Contains duplicate invoice numbers

---

## 4. Test Execution Plan

### Phase 1: Critical Authentication & Authorization (Week 1)
- ✅ Authentication endpoints
- 🔄 Password reset flow
- 🔄 Duplicate registration prevention
- 🔄 Cross-user access prevention
- 🔄 Authorization policies

### Phase 2: Core Invoice & Client Management (Week 1-2)
- ✅ Invoice CRUD operations
- 🔄 Invoice filtering (overdue)
- 🔄 Client CRUD operations
- 🔄 Client language settings

### Phase 3: Reminder Workflow (Week 2-3)
- ✅ CSV Import high-priority tests
- ✅ Reminder scheduler execution
- ✅ Email sending with templates
- 🔄 Missing template handling

### Phase 4: Configuration Management (Week 3)
- 🔄 Reminder schedule management
- 🔄 Email template management
- 🔄 SMTP settings management
- 🔄 Dashboard endpoints

---

## 5. Test Environment Setup

### 5.1 Database
- SQLite for unit/feature tests (in-memory)
- PostgreSQL for integration tests (test database)
- Database seeding with factories
- Transaction rollback between tests

### 5.2 Mail
- Laravel Mail fake for testing
- Mailtrap for manual testing
- SMTP sandbox for integration tests

### 5.3 Queue
- Sync queue driver for unit tests
- Database queue driver for integration tests
- Queue fake for testing job dispatch

### 5.4 Storage
- Local storage for CSV upload tests
- Temp directory cleanup after tests

---

## 6. Continuous Integration

### 6.1 GitHub Actions Workflow
```yaml
- Run PHPUnit tests
- Code coverage report (Codecov)
- Static analysis (PHPStan, Psalm)
- Code style check (Laravel Pint)
```

### 6.2 Pre-commit Hooks
- Run unit tests
- Format code with Pint
- Check for syntax errors

---

## 7. Test Metrics & Reporting

### 7.1 Coverage Targets
- **Overall**: 75%+
- **Critical Features**: 90%+
- **Controllers**: 70%+
- **Jobs/Commands**: 85%+

### 7.2 Success Criteria
- All critical and high-priority feature tests passing
- No P0/P1 bugs open
- Code coverage meets targets
- All authentication and authorization tests passing

---

## 8. Test Priorities

### P0 - Critical (Must Have)
- Authentication flow (registration, login, logout, token validation)
- CSV import core functionality (valid data, validation errors, client handling)
- Reminder scheduler execution (all timing scenarios)
- Email sending with templates (success, failure, retries, idempotency)
- Invoice CRUD operations
- Authorization/Security (cross-user access prevention)
- SMTP configuration and password encryption

### P1 - High (Should Have)
- Multi-language support (templates, fallback)
- Template rendering edge cases
- Audit logging
- Error handling & retries
- Client management
- Reminder schedule management
- Dashboard metrics

---

## 9. Known Test Gaps

### Current Focus
This test plan focuses exclusively on **high-priority feature tests** for the critical business workflows:
- Authentication & Authorization
- CSV Import
- Invoice & Client Management
- Reminder Scheduling & Email Sending
- SMTP & Template Configuration
- Dashboard Metrics

### Excluded from Current Scope
- ❌ **Unit Tests**: Service-level and model-level unit tests
- ❌ **Medium/Low Priority Tests**: Non-critical edge cases and performance tests
- ❌ **Frontend Tests**: No Vue.js component tests
- ❌ **E2E Tests**: No browser automation tests (Cypress/Playwright)
- ❌ **Load Tests**: No performance/stress testing
- ❌ **Security Tests**: No penetration testing or vulnerability scanning

---

## 10. Test Execution Commands

```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature
php artisan test --testsuite=Unit

# Run specific test file
php artisan test tests/Feature/ImportTest.php

# Run with coverage
php artisan test --coverage

# Run with coverage minimum threshold
php artisan test --coverage --min=80

# Run specific test method
php artisan test --filter testCsvImportWithValidData

# Run tests in parallel
php artisan test --parallel

# Run tests with detailed output
php artisan test --verbose
```

---

## 11. Test Maintenance

### Regular Reviews
- **Weekly**: Review failing tests, update as needed
- **Before Release**: Full regression test run
- **After Bug Fix**: Add regression test for the bug

### Test Data Refresh
- Update factories when models change
- Refresh CSV templates with real-world examples
- Update expected outputs when business logic changes

### Documentation
- Keep test plan in sync with PRD
- Document complex test scenarios
- Maintain test data documentation

---

## 12. Appendix

### A. Test Status Legend
- ✅ **Exists**: Test is implemented and passing
- 🔄 **Needed**: Test needs to be created
- ⚠️ **Failing**: Test exists but currently failing
- 🚧 **In Progress**: Test is being written
- ❌ **Blocked**: Test cannot be completed (dependency)

### B. Test Naming Conventions
- **Feature Tests**: `test_description_with_underscores`
- **Test Classes**: `{Feature}Test.php` (e.g., `InvoiceTest.php`)

### C. Assertion Guidelines
- Use descriptive assertion messages
- Test one concept per test method
- Arrange-Act-Assert pattern
- Focus on critical and high-priority scenarios

---

## Document Change Log

| Date | Version | Changes | Author |
|------|---------|---------|--------|
| 2025-10-27 | 1.0 | Initial test plan created | AI Assistant |

