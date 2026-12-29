# School Organization Event Management System

Local setup guide for the Laravel application. The system includes Dashboard, Event Management, Attendance, Members, and Account areas, with Admin and Officer roles.

## Requirements

- PHP 8.3 or later
- Composer
- Node.js and npm
- SQLite

## Install and run

From the project directory, install the PHP dependencies and create the local environment file:

```bash
composer install
cp .env.example .env
```

Create the SQLite database file if it does not exist, then generate the app key, run all migrations, and load the demo records:

```bash
touch database/database.sqlite
php artisan key:generate
php artisan migrate --seed
```

Install the frontend packages and start Vite:

```bash
npm install
npm run dev
```

In a second terminal, start Laravel:

```bash
php artisan serve
```

Open the local address printed by `php artisan serve`. Leave both the Laravel server and `npm run dev` running while using the app.

## Demo accounts

| Role | Email | Password |
|---|---|---|
| Admin | `admin@org.test` | `password` |
| Officer | `staff@org.test` | `password` |
| Officer | `officer@org.test` | `password` |

These accounts are for local demonstration. New registrations are assigned the Officer role by default.

## Roles and navigation

- **Dashboard** shows summary totals, attendance rate, and pending booking requests.
- **Event Management** contains bookings, booking requests, and required-resource requests.
- **Attendance** contains attendance records and the Members directory.
- **Account** contains My Profile and Log Out.
- **Officer** manages event, booking, member, and attendance records and submits resource requests.
- **Admin** reviews and approves or rejects booking and required-resource requests. Admin can view other modules but cannot manage their records.

## Demo data

Running `php artisan migrate --seed` creates sample members, attendance records, bookings, booking requests, required-resource requests, and events. The demo seeders use stable keys so they can be run again without creating duplicate sample rows.
