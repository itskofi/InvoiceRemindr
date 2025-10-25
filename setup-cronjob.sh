#!/bin/bash

# InvoiceRemindr Cronjob Setup Script
# This script helps you set up the automatic reminder cronjob

set -e

echo "════════════════════════════════════════════════════════════════"
echo "  InvoiceRemindr - Cronjob Setup"
echo "════════════════════════════════════════════════════════════════"
echo ""

# Get the directory where the script is located
SCRIPT_DIR="$( cd "$( dirname "${BASH_SOURCE[0]}" )" && pwd )"
PROJECT_DIR="$SCRIPT_DIR/invoiceremindr"

echo "📂 Project directory: $PROJECT_DIR"
echo ""

# Check if we're using Sail
if [ -f "$PROJECT_DIR/vendor/bin/sail" ]; then
    USE_SAIL=true
    ARTISAN_CMD="$PROJECT_DIR/vendor/bin/sail artisan"
    echo "🐳 Laravel Sail detected"
else
    USE_SAIL=false
    ARTISAN_CMD="php $PROJECT_DIR/artisan"
    echo "🚀 Standard Laravel installation detected"
fi
echo ""

# Test if artisan is accessible
echo "🧪 Testing artisan command..."
if $USE_SAIL; then
    cd "$PROJECT_DIR" && ./vendor/bin/sail artisan --version > /dev/null 2>&1
else
    php "$PROJECT_DIR/artisan" --version > /dev/null 2>&1
fi

if [ $? -eq 0 ]; then
    echo "✅ Artisan is accessible"
else
    echo "❌ Error: Cannot access artisan command"
    exit 1
fi
echo ""

# Test the scheduler
echo "🧪 Testing Laravel Scheduler..."
if $USE_SAIL; then
    cd "$PROJECT_DIR" && ./vendor/bin/sail artisan schedule:list
else
    php "$PROJECT_DIR/artisan" schedule:list
fi
echo ""

# Generate the cron entry
if $USE_SAIL; then
    CRON_ENTRY="* * * * * cd $PROJECT_DIR && ./vendor/bin/sail artisan schedule:run >> /dev/null 2>&1"
else
    CRON_ENTRY="* * * * * cd $PROJECT_DIR && php artisan schedule:run >> /dev/null 2>&1"
fi

echo "════════════════════════════════════════════════════════════════"
echo "  Cronjob Configuration"
echo "════════════════════════════════════════════════════════════════"
echo ""
echo "To enable automatic reminders, add this line to your crontab:"
echo ""
echo "────────────────────────────────────────────────────────────────"
echo "$CRON_ENTRY"
echo "────────────────────────────────────────────────────────────────"
echo ""
echo "📋 To install, run:"
echo "   1. crontab -e"
echo "   2. Add the line above"
echo "   3. Save and exit"
echo ""
echo "Or run this command to add it automatically:"
echo ""
echo "   (crontab -l 2>/dev/null; echo \"$CRON_ENTRY\") | crontab -"
echo ""

# Ask if user wants to add it now
read -p "❓ Would you like to add this cronjob now? (y/N): " -n 1 -r
echo ""
if [[ $REPLY =~ ^[Yy]$ ]]; then
    # Check if cron entry already exists
    if crontab -l 2>/dev/null | grep -q "schedule:run"; then
        echo "⚠️  A schedule:run cronjob already exists. Skipping..."
    else
        (crontab -l 2>/dev/null; echo "$CRON_ENTRY") | crontab -
        echo "✅ Cronjob added successfully!"
    fi
else
    echo "ℹ️  Skipped automatic installation."
fi

echo ""
echo "════════════════════════════════════════════════════════════════"
echo "  Verification"
echo "════════════════════════════════════════════════════════════════"
echo ""
echo "📋 Current crontab:"
crontab -l 2>/dev/null || echo "   (empty)"
echo ""

echo "════════════════════════════════════════════════════════════════"
echo "  Testing"
echo "════════════════════════════════════════════════════════════════"
echo ""
echo "To test the reminder command manually, run:"
echo ""
if $USE_SAIL; then
    echo "   cd $PROJECT_DIR && ./vendor/bin/sail artisan reminders:send"
else
    echo "   cd $PROJECT_DIR && php artisan reminders:send"
fi
echo ""
echo "To test the scheduler manually, run:"
echo ""
if $USE_SAIL; then
    echo "   cd $PROJECT_DIR && ./vendor/bin/sail artisan schedule:run"
else
    echo "   cd $PROJECT_DIR && php artisan schedule:run"
fi
echo ""

echo "════════════════════════════════════════════════════════════════"
echo "  Important Notes"
echo "════════════════════════════════════════════════════════════════"
echo ""
echo "✓ The scheduler runs every minute and checks what needs to run"
echo "✓ reminders:send is configured to run every 30 minutes"
echo "✓ Reminders are sent within ±30 minutes of the configured time"
echo "✓ Queue worker must be running (already configured in docker-compose)"
echo ""
echo "📚 For more information, see: CRONJOB_SETUP.md"
echo ""
echo "✅ Setup complete!"

