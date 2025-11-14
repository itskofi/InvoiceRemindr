# CSV Import Format Guide

This guide explains how to format your CSV file for importing invoices into InvoiceRemindr.

## Required Columns

Your CSV file must contain the following columns in the exact order specified:

| Column | Description | Format | Example |
|--------|-------------|--------|---------|
| `client_name` | Client's full name | Text | John Doe |
| `client_email` | Client's email address | Valid email | john@example.com |
| `invoice_number` | Unique invoice number | Text | INV-2024-001 |
| `invoice_date` | Date invoice was issued | YYYY-MM-DD | 2024-01-15 |
| `due_date` | Payment due date | YYYY-MM-DD | 2024-02-15 |
| `amount` | Invoice amount | Decimal number | 1500.00 |
| `currency` | Currency code | 3-letter code | EUR |

## Example CSV File

```csv
client_name,client_email,invoice_number,invoice_date,due_date,amount,currency
John Doe,john@example.com,INV-2024-001,2024-01-15,2024-02-15,1500.00,EUR
Jane Smith,jane@example.com,INV-2024-002,2024-01-16,2024-02-16,2500.50,EUR
Bob Johnson,bob@example.com,INV-2024-003,2024-01-17,2024-02-17,750.25,USD
```

## Data Validation Rules

### Client Name
- **Required**: Yes
- **Format**: Any text
- **Length**: 1-255 characters
- **Example**: "John Doe", "Acme Corporation"

### Client Email
- **Required**: Yes
- **Format**: Valid email address
- **Example**: "john@example.com", "contact@acme.com"

### Invoice Number
- **Required**: Yes
- **Format**: Any text
- **Length**: 1-255 characters
- **Uniqueness**: Must be unique per user
- **Example**: "INV-2024-001", "2024-001", "INV001"

### Invoice Date
- **Required**: Yes
- **Format**: YYYY-MM-DD
- **Example**: "2024-01-15", "2024-12-31"

### Due Date
- **Required**: Yes
- **Format**: YYYY-MM-DD
- **Validation**: Must be after invoice date
- **Example**: "2024-02-15", "2024-12-31"

### Amount
- **Required**: Yes
- **Format**: Decimal number
- **Range**: Must be greater than 0
- **Decimal places**: Up to 2 decimal places
- **Example**: "1500.00", "2500.50", "100"

### Currency
- **Required**: Yes
- **Format**: 3-letter ISO currency code
- **Length**: Exactly 3 characters
- **Case**: Uppercase recommended
- **Example**: "EUR", "USD", "GBP", "CHF"

## Supported Currency Codes

| Code | Currency | Code | Currency |
|------|----------|------|----------|
| EUR | Euro | USD | US Dollar |
| GBP | British Pound | CHF | Swiss Franc |
| CAD | Canadian Dollar | AUD | Australian Dollar |
| JPY | Japanese Yen | CNY | Chinese Yuan |
| SEK | Swedish Krona | NOK | Norwegian Krone |
| DKK | Danish Krone | PLN | Polish Zloty |
| CZK | Czech Koruna | HUF | Hungarian Forint |

## Common Issues and Solutions

### 1. Date Format Errors
**Problem**: Dates not recognized
**Solution**: Use YYYY-MM-DD format (ISO 8601)

❌ **Wrong**: 15/01/2024, 01-15-2024, 15.01.2024
✅ **Correct**: 2024-01-15

### 2. Amount Format Errors
**Problem**: Amount not recognized as number
**Solution**: Use decimal point (.) not comma

❌ **Wrong**: 1500,00, 1.500,00
✅ **Correct**: 1500.00

### 3. Currency Code Errors
**Problem**: Currency not recognized
**Solution**: Use 3-letter ISO codes in uppercase

❌ **Wrong**: euro, Euro, €, $
✅ **Correct**: EUR, USD

### 4. Duplicate Invoice Numbers
**Problem**: Invoice number already exists
**Solution**: Use unique invoice numbers

❌ **Wrong**: Same invoice number for different invoices
✅ **Correct**: Each invoice has a unique number

### 5. Invalid Email Addresses
**Problem**: Email format not valid
**Solution**: Use proper email format

❌ **Wrong**: john@, @example.com, john.example.com
✅ **Correct**: john@example.com

## File Requirements

### File Format
- **Format**: CSV (Comma-Separated Values)
- **Encoding**: UTF-8
- **Line endings**: Unix (LF) or Windows (CRLF)

### File Size
- **Maximum size**: 2MB
- **Maximum rows**: 1000 invoices per import

### File Name
- **Extension**: .csv or .txt
- **Characters**: Avoid special characters in filename

## Import Process

### 1. Prepare Your CSV
1. Create a CSV file with the required columns
2. Fill in your invoice data
3. Validate the data format
4. Save as UTF-8 encoded CSV

### 2. Upload and Validate
1. Go to the Import page in InvoiceRemindr
2. Click "Choose File" and select your CSV
3. Click "Validate" to check for errors
4. Review the validation results

### 3. Fix Errors (if any)
1. Correct any validation errors in your CSV
2. Re-upload the corrected file
3. Validate again until all errors are resolved

### 4. Execute Import
1. Click "Import" to execute the import
2. Review the import results
3. Check your invoices in the Invoices list

## Import Results

After importing, you'll see a summary:

- **Imported Clients**: Number of new clients created
- **Imported Invoices**: Number of invoices imported
- **Skipped Invoices**: Number of invoices skipped (duplicates)
- **Errors**: Any errors that occurred during import

## Tips for Success

1. **Test with small files first**: Start with 5-10 invoices
2. **Use consistent formatting**: Keep date and amount formats consistent
3. **Check for duplicates**: Ensure invoice numbers are unique
4. **Validate email addresses**: Make sure all email addresses are valid
5. **Backup your data**: Keep a copy of your original CSV file

## Sample Files

### Minimal Example
```csv
client_name,client_email,invoice_number,invoice_date,due_date,amount,currency
John Doe,john@example.com,INV-001,2024-01-01,2024-01-31,1000.00,EUR
```

### Complete Example
```csv
client_name,client_email,invoice_number,invoice_date,due_date,amount,currency
Acme Corporation,contact@acme.com,INV-2024-001,2024-01-15,2024-02-15,2500.00,EUR
John Smith,john@smith.com,INV-2024-002,2024-01-16,2024-02-16,1500.50,EUR
Jane Doe,jane@doe.com,INV-2024-003,2024-01-17,2024-02-17,750.25,USD
Bob Johnson,bob@johnson.com,INV-2024-004,2024-01-18,2024-02-18,3200.00,EUR
```

## Support

If you encounter issues with CSV import:

1. Check the validation errors carefully
2. Ensure all required columns are present
3. Verify data format matches the requirements
4. Try importing a smaller file first
5. Contact support if problems persist
