# Quick Fix for Email Not Sending

## Problem
The email is not being sent because the **queue worker is not running**.

## Why This Happens
The `SubscriptionActivated` email class implements `ShouldQueue`, which means:
- Emails are added to the database `jobs` table
- They wait there until a queue worker processes them
- Without a running queue worker, emails never get sent

## Solution 1: Start the Queue Worker (Recommended)

### Step 1: Ensure Docker/Sail is Running
```bash
cd /Users/kofi/Documents/InvoiceRemindr/invoiceremindr

# Start Sail containers
./vendor/bin/sail up -d
```

### Step 2: Start Queue Worker
```bash
# Open a new terminal tab/window and run:
./vendor/bin/sail artisan queue:work

# Keep this terminal open!
```

You should see output like:
```
[2025-11-04 ...] Processing: App\Mail\SubscriptionActivated
[2025-11-04 ...] Processed:  App\Mail\SubscriptionActivated
```

### Step 3: Test
1. Complete a test subscription
2. Watch the queue worker terminal for processing
3. Check email at theplcid@gmail.com

## Solution 2: Send Emails Immediately (Testing Only)

If you want to test without running the queue worker, temporarily make emails send immediately:

### Option A: Change Queue Connection
Edit `.env`:
```env
# Change from:
QUEUE_CONNECTION=database

# To:
QUEUE_CONNECTION=sync
```

Then restart Sail:
```bash
./vendor/bin/sail restart
```

### Option B: Remove ShouldQueue from Email Class
Edit `app/Mail/SubscriptionActivated.php`:

```php
// Remove 'implements ShouldQueue'
class SubscriptionActivated extends Mailable // Remove: implements ShouldQueue
{
    use Queueable, SerializesModels;
    // ... rest of code
}
```

**Note:** After testing, change back to `QUEUE_CONNECTION=database` and add `implements ShouldQueue` back for production use.

## Verify Email Configuration

Check if emails can be sent at all:

```bash
./vendor/bin/sail artisan tinker

# In tinker:
Mail::raw('Test email from InvoiceRemindr', function($msg) {
    $msg->to('theplcid@gmail.com')->subject('Test Email');
});
```

If this fails, check:
1. Gmail credentials are correct
2. "Less secure app access" or App Password is set up
3. Mail configuration in `.env` is correct

## Check for Pending/Failed Jobs

```bash
# Check pending jobs
./vendor/bin/sail artisan queue:work --once

# Check failed jobs
./vendor/bin/sail artisan queue:failed

# Retry all failed jobs
./vendor/bin/sail artisan queue:retry all

# Clear all pending jobs (if needed)
./vendor/bin/sail artisan queue:flush
```

## Debug Checklist

- [ ] Docker Desktop is running
- [ ] Sail containers are up (`./vendor/bin/sail ps`)
- [ ] Queue worker is running in a separate terminal
- [ ] `.env` has correct mail configuration
- [ ] Test email sends successfully via tinker
- [ ] Webhook is being received (check Stripe CLI output)
- [ ] Subscription status changes to 'active' in database
- [ ] "Subscription activation email sent" appears in logs

## Common Issues

### "Docker is not running"
Solution: Open Docker Desktop application first, wait for it to fully start, then run `./vendor/bin/sail up -d`

### "Connection refused" for mail
Solution: Check Gmail credentials, ensure App Password is used (not regular password)

### Jobs stuck in queue
Solution: Make sure queue worker is running. Check for errors with:
```bash
./vendor/bin/sail artisan queue:failed
```

### Email sent but not received
Solution: 
1. Check spam folder
2. Verify Gmail sent the email (check Sent folder)
3. Check Laravel logs for errors
4. Test with a different email address

## Production Setup

For production, use a process manager like Supervisor to keep queue worker running:

```ini
[program:invoiceremindr-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/path/to/storage/logs/worker.log
stopwaitsecs=3600
```

Or use Laravel Horizon for advanced queue management.
