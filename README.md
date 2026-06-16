# Institute Management CRM

A Laravel 12 management system for coaching institutes, tuition centers, and skill training programs. It includes public enquiry forms plus separate admin, teacher, and student portals for daily institute operations.

## Live Project

Live demo: [Open the project](https://your-live-project-url.com)

Replace the URL above with your deployed app link after hosting the project. Keep this link near the top of the README so visitors can access the live project immediately from GitHub.

## Features

- Public landing page with coaching and computer course enquiry forms
- Admin dashboard with students, teachers, classes, timetable, attendance, fees, invoices, and reports
- Teacher portal for assigned students, timetable, and attendance
- Student portal for profile, fees, attendance, timetable, and invoices
- Student profile update request flow with admin approval
- Fee tracking with paid, unpaid, and partial payment support
- Bill and invoice preview/download support
- SMTP/mail settings and student bill email workflow
- Configurable institute branding from environment variables

## Tech Stack

- Laravel 12
- PHP 8.2+
- MySQL
- Blade

## Requirements

Before running the project, install:

- PHP 8.2 or newer
- Composer
- Node.js and npm
- MySQL or a compatible database

## Local Setup

Clone the repository:

```bash
git clone git@github.com:ashishbaghel2dev/Institute-Management-CRM.git
cd your-repository-name
```

Install dependencies:

```bash
composer install
npm install
```

Create the environment file:

```bash
cp .env.example .env
php artisan key:generate
```

Update the database settings in `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=coaching
DB_USERNAME=root
DB_PASSWORD=
```

Run migrations:

```bash
php artisan migrate
```

Start the Laravel server:

```bash
php artisan serve
```

Start Vite in another terminal:

```bash
npm run dev
```

Open the local app:

```text
http://127.0.0.1:8000
```

## Build For Production

Create optimized frontend assets:

```bash
npm run build
```

Clear and cache Laravel configuration:

```bash
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Deployment Checklist

Use this checklist when making the project accessible online:

- Upload the project to a hosting provider that supports PHP 8.2+, Composer, Node, and MySQL.
- Point the web root to the `public` directory.
- Set `APP_ENV=production`.
- Set `APP_DEBUG=false`.
- Set `APP_URL` to your live domain.
- Configure database credentials in `.env`.
- Run `composer install --no-dev --optimize-autoloader`.
- Run `npm install` and `npm run build`.
- Run `php artisan migrate --force`.
- Configure storage permissions for `storage` and `bootstrap/cache`.
- Configure mail settings if invoice emails are needed.
- Replace the live demo URL at the top of this README with your actual hosted link.

## Login Access

The application uses username and password login. Admin users can create and manage teacher and student accounts from the dashboard.

For a public GitHub demo, add safe demo credentials here after creating them on your hosted project:

```text
Admin URL: /login
Username: demo-admin
Password: demo-password
```

Do not publish real institute credentials in this file.

## Branding

The project is designed to be reused for different institutes. Update these values in `.env`:

```dotenv
APP_NAME="Coaching Management Template"
INSTITUTION_NAME="${APP_NAME}"
INSTITUTION_TAGLINE="Complete coaching institute management for academics, attendance, fees, and student communication."
INSTITUTION_COACHING_NAME="Coaching Program"
INSTITUTION_COMPUTER_NAME="Computer Program"
INSTITUTION_ADDRESS="Add your institute address"
INSTITUTION_EMAIL="hello@example.com"
INSTITUTION_PHONE="0000000000"
INSTITUTION_DISPLAY_PHONE="00000 00000"
INSTITUTION_LOGO="images/template-logo.svg"
```

Other labels, payment modes, and institute-specific settings are available in `config/institution.php`.

## Important Routes

```text
/                  Public home page
/login             Login page
/dashboard         Admin dashboard
/teacher/dashboard Teacher dashboard
/student/dashboard Student dashboard
/query/coaching    Coaching enquiry form
/query/computer    Computer course enquiry form
```

## Testing

Run the test suite:

```bash
php artisan test
```

## License

This project is open for customization. Update this section with your preferred license before publishing the repository publicly.
