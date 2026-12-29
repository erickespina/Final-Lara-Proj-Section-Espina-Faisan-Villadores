# School Organization Event Management System

A Laravel web application for managing school organization events. This repository is the group's shared project; each member works on a separate branch and integrates changes through pull requests.

## Member 1 Foundation

- Laravel Breeze login and registration
- Admin and Officer roles
- Officers manage event, booking, member, and attendance records
- Admins approve or reject booking and required-resource requests
- Dashboard summary cards and a Chart.js attendance chart
- Shared application layout and navigation

The Members and Bookings pages in this branch are placeholders until their module work is integrated.

## Requirements

- PHP 8.3 or later
- Composer
- Node.js and npm
- SQLite (the supplied `.env.example` uses SQLite)

## Local Setup

```bash
composer install
cp .env.example .env
```

If `database/database.sqlite` does not exist, create an empty file there. Then run:

```bash
php artisan key:generate
php artisan migrate --seed
npm install
npm run dev
```

In a second terminal, start Laravel:

```bash
php artisan serve
```

Open the local URL printed by `php artisan serve`. Keep `npm run dev` running while using the app.

## Demo Accounts

| Role | Email | Password |
|---|---|---|
| Admin | `admin@org.test` | `password` |
| Officer | `staff@org.test` | `password` |

These accounts are created by `php artisan migrate --seed` for local demonstration.

## Member Branches

| Member | Branch | Assignment |
|---|---|---|
| Member 1 (Espina) | `dev-member1-Espina` | Authentication, roles, dashboard, shared layout, integration |
| Member 2 (Faisan) | `dev-member2-Faisan` | Main records module |
| Member 3 (Villadores) | `dev-member3-VIlladores` | Transaction and attendance module |

The Member 2 and Member 3 branches still need review and integration into Member 1's branch.

## Final Submission Items

Before submission, add the confirmed section and complete group-member details, the final ERD image, screenshots of each finished module, and final setup instructions or changes that differ from this guide.
