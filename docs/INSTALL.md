# Installation Guide

This guide will help you set up InvoiceRemindr on your local development machine or production server.

## Prerequisites

### Required Software

- **Docker & Docker Compose**: For containerized development environment
- **Node.js 18+**: For frontend development
- **npm**: Package manager for Node.js
- **Git**: Version control

### Optional (for production)

- **PHP 8.2+**: If not using Docker
- **Composer**: PHP dependency manager
- **PostgreSQL**: If not using Docker
- **Redis**: If not using Docker

## Development Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
cd InvoiceRemindr
```

### 2. Start the Backend Services

```bash
cd invoiceremindr
./vendor/bin/sail up -d
```

This will start:
- Laravel application (port 8000)
- PostgreSQL database (port 5432)
- Redis (port 6379)
- Mailpit (port 8025)

### 3. Install Backend Dependencies

```bash
./vendor/bin/sail composer install
```

### 4. Set Up the Database

```bash
# Copy environment file
cp .env.example .env

# Generate application key
./vendor/bin/sail artisan key:generate

# Run migrations
./vendor/bin/sail artisan migrate

# Seed the database with default data
./vendor/bin/sail artisan db:seed
```

### 5. Set Up the Frontend

```bash
cd frontend
npm install
```

### 6. Start the Frontend Development Server

```bash
npm run dev
```

The frontend will be available at http://localhost:5173

### 7. Access the Application

- **Frontend**: http://localhost:5173
- **Backend API**: http://localhost:8000
- **Mailpit (Email Testing)**: http://localhost:8025

### 8. Default Login Credentials

- **Email**: test@example.com
- **Password**: password

## Production Installation

### 1. Server Requirements

- PHP 8.2 or higher
- PostgreSQL 12 or higher
- Redis 6 or higher
- Nginx or Apache
- SSL certificate

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install --optimize-autoloader --no-dev

# Install Node.js dependencies
cd frontend
npm install
npm run build
```

### 3. Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Edit environment variables
nano .env
```

Required environment variables:

```env
APP_NAME="InvoiceRemindr"
APP_ENV=production
APP_KEY=base64:your-generated-key
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=invoiceremindr
DB_USERNAME=your-db-user
DB_PASSWORD=your-db-password

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

QUEUE_CONNECTION=redis

MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-smtp-username
MAIL_PASSWORD=your-smtp-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@your-domain.com
MAIL_FROM_NAME="InvoiceRemindr"
```

### 4. Database Setup

```bash
# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate --force

# Seed the database
php artisan db:seed --force
```

### 5. Queue Worker Setup

Create a Supervisor configuration file:

```ini
[program:invoiceremindr-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/your/app/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/path/to/your/app/storage/logs/worker.log
stopwaitsecs=3600
```

### 6. Scheduler Setup

Add this cron entry:

```bash
* * * * * cd /path/to/your/app && php artisan schedule:run >> /dev/null 2>&1
```

### 7. Web Server Configuration

#### Nginx Configuration

```nginx
server {
    listen 80;
    listen 443 ssl;
    server_name your-domain.com;
    root /path/to/your/app/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    # Handle frontend routes
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    # Handle API routes
    location /api {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 8. SSL Certificate

Use Let's Encrypt to get a free SSL certificate:

```bash
sudo certbot --nginx -d your-domain.com
```

## Troubleshooting

### Common Issues

1. **Permission Errors**
   ```bash
   sudo chown -R www-data:www-data /path/to/your/app
   sudo chmod -R 755 /path/to/your/app
   sudo chmod -R 775 /path/to/your/app/storage
   sudo chmod -R 775 /path/to/your/app/bootstrap/cache
   ```

2. **Queue Not Processing**
   - Check if Redis is running
   - Verify Supervisor configuration
   - Check worker logs

3. **Scheduler Not Running**
   - Verify cron job is set up
   - Check Laravel logs
   - Test manually: `php artisan schedule:run`

4. **Frontend Not Loading**
   - Check if Vite build completed successfully
   - Verify Nginx configuration
   - Check browser console for errors

### Logs

- **Laravel Logs**: `storage/logs/laravel.log`
- **Queue Worker Logs**: `storage/logs/worker.log`
- **Nginx Logs**: `/var/log/nginx/error.log`

## Development Commands

### Backend

```bash
# Run tests
./vendor/bin/sail artisan test

# Run specific test
./vendor/bin/sail artisan test --filter=AuthTest

# Clear cache
./vendor/bin/sail artisan cache:clear
./vendor/bin/sail artisan config:clear
./vendor/bin/sail artisan route:clear
./vendor/bin/sail artisan view:clear

# Run queue worker
./vendor/bin/sail artisan queue:work

# Run scheduler manually
./vendor/bin/sail artisan reminders:send
```

### Frontend

```bash
# Start development server
npm run dev

# Build for production
npm run build

# Run tests
npm run test

# Lint code
npm run lint
```

## Security Considerations

1. **Environment Variables**: Never commit `.env` files
2. **Database**: Use strong passwords and limit access
3. **SMTP**: Use secure connections (TLS/SSL)
4. **SSL**: Always use HTTPS in production
5. **Updates**: Keep dependencies updated
6. **Backups**: Regular database backups

## Performance Optimization

1. **Caching**: Enable Redis caching
2. **Queue**: Use Redis for background jobs
3. **Database**: Add proper indexes
4. **CDN**: Use CDN for static assets
5. **Monitoring**: Set up application monitoring

## Support

If you encounter issues during installation:

1. Check the logs for error messages
2. Verify all prerequisites are installed
3. Ensure all environment variables are set correctly
4. Check file permissions
5. Open an issue in the GitHub repository
