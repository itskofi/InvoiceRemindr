# InvoiceRemindr - Quick Start

## 🚀 Starting the Application

```bash
# Start all services (including queue worker)
./vendor/bin/sail up -d

# Check that all services are running
./vendor/bin/sail ps
```

You should see these services running:
- `laravel.test` - Main application
- `queue` - Queue worker (processes email jobs)
- `pgsql` - Database
- `redis` - Cache & optional queue backend
- `mailpit` - Email testing

## 📧 Sending Reminders

When you click "Send Reminder" in the UI:

1. ✅ **Job is queued** - Added to database immediately
2. ⏱️ **Queue worker picks it up** - Usually within seconds
3. 📨 **Email is sent** - Via your configured SMTP settings
4. ✔️ **History updated** - Shows in reminder history

### Important Notes:

- **Queue worker must be running** for emails to send
- Reminders are **non-blocking** - users see instant feedback
- Failed jobs are **automatically retried** (3 attempts)
- You can send **1000s of reminders** simultaneously

## 🔍 Monitoring

### View Queue Worker Logs
```bash
# See what the queue worker is doing
./vendor/bin/sail logs -f queue
```

### Check Failed Jobs
```bash
# List failed jobs
./vendor/bin/sail artisan queue:failed

# Retry all failed jobs
./vendor/bin/sail artisan queue:retry all
```

### Restart Queue Worker
If you make code changes to jobs:
```bash
./vendor/bin/sail restart queue
```

## ⚙️ Configuration

### Current Setup (Default)
- **Queue Driver**: Database (`QUEUE_CONNECTION=database`)
- **Storage**: Jobs stored in `jobs` table
- **Worker**: Runs automatically via Docker

### Upgrade to Redis (Recommended)
For better performance with high volumes:

1. Edit `.env`:
   ```env
   QUEUE_CONNECTION=redis
   ```

2. Restart services:
   ```bash
   ./vendor/bin/sail restart
   ```

## 🐛 Troubleshooting

### "Nothing happened" when clicking Send Reminder

**Check queue worker is running:**
```bash
docker ps | grep queue
# or
./vendor/bin/sail ps
```

**Check queue worker logs:**
```bash
./vendor/bin/sail logs queue
```

**Common issues:**
- ❌ Queue worker not running → Start with `./vendor/bin/sail up -d`
- ❌ SMTP not configured → Configure in Settings → SMTP
- ❌ No email templates → Check Email Templates section

### Emails Not Sending

1. Check SMTP settings are configured
2. Verify email templates exist
3. Check queue worker logs for errors
4. Check `failed_jobs` table

### Restart Everything
```bash
./vendor/bin/sail down
./vendor/bin/sail up -d
```

## 📊 Performance at Scale

| Reminders | Database Queue | Redis Queue |
|-----------|----------------|-------------|
| 1-100     | ~1-2 sec       | ~0.5-1 sec  |
| 1-1000    | ~10-20 sec     | ~5-10 sec   |
| 1000+     | Use Redis      | ~20-30 sec  |

**Tip**: For 1000+ customers, definitely use Redis!

## 🎯 Next Steps

1. ✅ Start services: `./vendor/bin/sail up -d`
2. ✅ Verify queue worker: `./vendor/bin/sail ps`
3. ✅ Configure SMTP: Settings → SMTP Configuration
4. ✅ Setup templates: Email Templates section
5. ✅ Test reminder: Create invoice → Send Reminder
6. ✅ Monitor: `./vendor/bin/sail logs -f queue`

## 📖 More Details

See [QUEUE_SETUP.md](./QUEUE_SETUP.md) for detailed documentation.

