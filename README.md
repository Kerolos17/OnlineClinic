# WellClinic - Telemedicine Platform

A bilingual (English/Arabic) telemedicine platform built with Laravel 12 and Filament 3.3 that connects patients with doctors for online consultations via Zoom.

## Features

-   🏥 **Doctor Management**: Complete doctor profiles with specializations and availability
-   📅 **Appointment Booking**: Real-time slot-based booking system
-   💳 **Payments (simulated)**: Each booking records a simulated payment in EGP. No real payment gateway is connected yet; the logic is isolated in `PaymentService` so one can be added later
-   🎥 **Zoom Integration**: Automatic Zoom meeting creation for consultations
-   📧 **Email Notifications**: Automated booking confirmations and reminders
-   🌐 **Bilingual Support**: Full English and Arabic support with RTL
-   🎨 **Admin Panel**: Powerful Filament-based admin interface

## Requirements

-   PHP 8.3+
-   MySQL/MariaDB
-   Composer
-   Node.js & npm
-   Zoom Account (for video consultations)

## Quick Start

### 1. Installation

```bash
# Clone the repository
git clone <repository-url>
cd wellclinic

# Install dependencies and setup
composer setup
```

This command will:

-   Install PHP dependencies
-   Copy `.env.example` to `.env`
-   Generate application key
-   Run database migrations
-   Install and build frontend assets

### 2. Configuration

Edit `.env` file and configure:

```env
# Database
DB_DATABASE=wellclinic
DB_USERNAME=root
DB_PASSWORD=

# Mail (Gmail example)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_FROM_ADDRESS=your-email@gmail.com

# Zoom API
ZOOM_ACCOUNT_ID=your-account-id
ZOOM_CLIENT_ID=your-client-id
ZOOM_CLIENT_SECRET=your-client-secret

# Queue (important!)
QUEUE_CONNECTION=database
```

### 3. Run Development Server

```bash
composer dev
```

This command runs:

-   Laravel development server (http://127.0.0.1:8000)
-   Queue worker (for background jobs)
-   Vite dev server (for hot module replacement)

**⚠️ Important**: The queue worker MUST be running for Zoom meetings and emails to work!

## Important: Queue Worker

The application uses Laravel queues for:

-   Creating Zoom meetings
-   Sending email notifications
-   Processing background tasks

### Development

Use the provided composer script:

```bash
composer dev
```

### Production

Use Supervisor to keep the queue worker running:

```ini
[program:wellclinic-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/wellclinic/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/path/to/wellclinic/storage/logs/worker.log
```

### Manual Processing

If you need to manually process pending Zoom meetings:

```bash
php scripts/process-zoom-jobs.php
```

## Scheduled Tasks

The application has scheduled tasks that run every 10 minutes to create Zoom meetings for upcoming appointments.

### Setup (Production)

Add to crontab:

```bash
* * * * * cd /path/to/wellclinic && php artisan schedule:run >> /dev/null 2>&1
```

### Windows (XAMPP)

Use Task Scheduler to run every minute:

```
C:\xampp\php\php.exe C:\xampp\htdocs\WellClinic\artisan schedule:run
```

## Admin Panel

Access the admin panel at: `http://127.0.0.1:8000/admin`

Create an admin user:

```bash
php artisan tinker
>>> \App\Models\User::create(['name_en' => 'Admin', 'name_ar' => 'مدير', 'email' => 'admin@example.com', 'password' => 'password', 'role' => 'admin']);
```

## Testing

```bash
composer test
```

## Code Style

Format code using Laravel Pint:

```bash
./vendor/bin/pint
```

## Zoom Health Check

Check the Zoom setup:

```bash
php scripts/verify-zoom-fix.php
```

This checks:

-   Zoom API configuration and connection
-   Queue configuration
-   Bookings and their Zoom meetings

## Troubleshooting

### Zoom meetings not being created?

1. Run the health check: `php scripts/verify-zoom-fix.php`
2. Check that the queue worker is running: `composer dev`
3. Check failed jobs: `php artisan queue:failed`
4. Manually process pending bookings: `php scripts/process-zoom-jobs.php`

### Emails not being sent?

1. Verify mail configuration in `.env`
2. Check that the queue worker is running
3. Send test emails: `php artisan email:test you@example.com`

## Documentation

-   [Zoom scripts](scripts/README.md) (Arabic)
-   [Redis Setup](REDIS_SETUP.md) (Arabic)

## Technology Stack

-   **Backend**: Laravel 12, Filament 3.3
-   **Frontend**: Tailwind CSS 4.0, Vite 7.0
-   **Database**: MySQL/MariaDB
-   **Testing**: Pest 4.1
-   **Code Quality**: Laravel Pint (PSR-12)

## License

This project is proprietary software.
