# Queue Setup Guide

## Overview

InvoiceRemindr uses Laravel queues to handle email sending asynchronously. This prevents blocking HTTP requests and allows the application to scale to handle many simultaneous reminder sends.

## How It Works

When you click "Send Reminder" or when automated reminders are triggered:
1. The job is added to a queue (stored in the database)
2. A queue worker picks up the job and processes it in the background
3. The email is sent without blocking the user's browser
4. Users see instant feedback while emails are sent behind the scenes

## Setup with Docker (Laravel Sail)

### Starting the Queue Worker

The `compose.yaml` already includes a queue worker service. To start it:

```bash
# Start all services including the queue worker
./vendor/bin/sail up -d

# Or if you prefer:
docker-compose up -d
```

The queue worker will automatically start and begin processing jobs.

### Monitoring the Queue Worker

To see the queue worker logs:

```bash
# View queue worker logs
./vendor/bin/sail logs queue

# Follow logs in real-time
./vendor/bin/sail logs -f queue
```

### Restarting the Queue Worker

If you make changes to the job code, you need to restart the queue worker:

```bash
# Restart just the queue worker
./vendor/bin/sail restart queue

# Or restart all services
./vendor/bin/sail restart
```

## Alternative: Redis Queue (Recommended for Production)

For better performance, you can use Redis instead of the database for queues:

### 1. Update `.env`:

```env
QUEUE_CONNECTION=redis
```

### 2. Restart services:

```bash
./vendor/bin/sail restart
```

Redis is faster and more efficient for queue operations, especially with high volumes.

## Manual Queue Worker (Without Docker)

If you're not using Docker, run the queue worker manually:

```bash
# Run the queue worker
php artisan queue:work

# Run with specific options
php artisan queue:work --tries=3 --timeout=90

# Run in the background (production)
nohup php artisan queue:work --tries=3 --timeout=90 > /dev/null 2>&1 &
```

## Production Deployment

For production, you should use a process monitor like Supervisor to keep the queue worker running:

### Example Supervisor Configuration

Create `/etc/supervisor/conf.d/invoiceremindr-worker.conf`:

```ini
[program:invoiceremindr-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/invoiceremindr/artisan queue:work --tries=3 --timeout=90
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=4
redirect_stderr=true
stdout_logfile=/var/log/invoiceremindr-worker.log
stopwaitsecs=3600
```

Then:

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start invoiceremindr-worker:*
```

## Queue Monitoring

### Check Queue Status

```bash
# View jobs in the queue
./vendor/bin/sail artisan queue:monitor

# Clear failed jobs
./vendor/bin/sail artisan queue:flush

# Retry failed jobs
./vendor/bin/sail artisan queue:retry all
```

### Database Tables

Jobs are stored in these tables:
- `jobs` - Pending jobs
- `failed_jobs` - Failed jobs (for retry/debugging)
- `job_batches` - Batch job tracking

## Troubleshooting

### Jobs Not Processing

1. **Check if queue worker is running:**
   ```bash
   docker ps | grep queue
   ```

2. **Check queue worker logs:**
   ```bash
   ./vendor/bin/sail logs queue
   ```

3. **Check for failed jobs:**
   ```bash
   ./vendor/bin/sail artisan queue:failed
   ```

### Retry Failed Jobs

```bash
# Retry a specific failed job
./vendor/bin/sail artisan queue:retry <job-id>

# Retry all failed jobs
./vendor/bin/sail artisan queue:retry all
```

### Clear All Jobs

```bash
# Clear all pending jobs (use with caution!)
./vendor/bin/sail artisan queue:clear

# Flush all failed jobs
./vendor/bin/sail artisan queue:flush
```

## Performance Tips

1. **Use Redis for queues** - Much faster than database queues
2. **Run multiple workers** - Increase `numprocs` in Supervisor config
3. **Monitor queue size** - Set up alerts if queue grows too large
4. **Set appropriate timeouts** - Adjust `--timeout` based on job complexity
5. **Use job batching** - For bulk operations, use Laravel's job batching

## Benefits of Async Queues

✅ **Non-blocking** - Users don't wait for emails to send
✅ **Scalable** - Handle 1000s of concurrent sends
✅ **Reliable** - Automatic retries on failure
✅ **Monitoring** - Track job status and failures
✅ **Performance** - Better resource utilization

## Next Steps

1. Start your Docker services with `./vendor/bin/sail up -d`
2. Verify the queue worker is running with `./vendor/bin/sail ps`
3. Test by sending a reminder from the UI
4. Monitor logs with `./vendor/bin/sail logs -f queue`
5. Check the reminder history to confirm delivery

