# LifeSync

A personal planner and photo diary built for CSE470.

## Versions and requirements

| Component | Version |
| --- | --- |
| Backend | Laravel 12.41.1, PHP 8.2+ with PDO MySQL, Composer 2 |
| Frontend | Vue 3.5.24, Inertia Vue 2.3.7, Tailwind CSS 3.4.18, Vite 7.2.2 |
| Build tools | Node.js 20.19+ (20.x) or 22.12+, with npm |
| Database | MySQL or MariaDB |

## Run locally

### 1. Clone and install

```sh
git clone https://github.com/znix17/CSE470-Project.git
cd CSE470-Project
composer install
npm ci --include=dev
```

On Windows, use `npm.cmd` if PowerShell blocks `npm`. On case-sensitive filesystems, rename the `Database` directory to `database` before running migrations.

### 2. Configure LifeSync

Start MySQL or MariaDB. Create a database or select your existing LifeSync database in phpMyAdmin.

If `.env` is missing, copy `.env.example` to `.env`. Replace the placeholders below with your local settings. Keep credentials in your private `.env` file.

```dotenv
APP_NAME=LifeSync
APP_URL=http://127.0.0.1:8001
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password
MAIL_MAILER=log
```

For a new installation with an empty `APP_KEY`, run `php artisan key:generate`. For an existing installation, keep the original key, back up the database, and check `php artisan migrate:status` before applying migrations.

```sh
php artisan config:clear
php artisan migrate
```

If upgrading from public journal photo storage, run `php artisan journal:protect-images`.

### 3. Start the app

Keep both terminals running in the project folder.

| Terminal | Command |
| --- | --- |
| Laravel | `php artisan serve --host=127.0.0.1 --port=8001` |
| Vite | `npm run dev` |

Open [LifeSync](http://127.0.0.1:8001) and sign in or register. For a new account, open the verification link from `storage/logs/laravel.log` in the same browser.

### Optional checks

Run `composer test` with PDO SQLite enabled, `node --test tests/js/scheduleTimes.test.js` for schedule times, and `npm run build` for the frontend.

## Features

| Feature | Details |
| --- | --- |
| Today | Check tasks, meetings, weather, and the time. Read a daily quote or start a focus timer. |
| Planner | Organize tasks, notes, and meetings by date. Set weekly goals and export meetings to a calendar. |
| Schedule | Build a recurring timetable, edit activities, and see what’s happening now and next. |
| Journal | Organize dated entries and private photos into books. |
| Mood insights | Log a mood and review the last 30 days in a calendar and trend chart. |
| Responsive design | Switch between Mobile or Desktop|

## Preview

![Today dashboard with tasks, a focus timer, and sample weather](docs/screenshots/today-desktop.jpg)

![Monthly planner with birthdays for Linus, Franklin, and Lucy](docs/screenshots/planner-desktop.jpg)

![Weekly school schedule with classes, piano lessons, and a doctor’s appointment](docs/screenshots/schedule-desktop.jpg)

<p align="center">
  <img src="docs/screenshots/schedule-mobile.jpg" width="30%" alt="Wednesday schedule on mobile">
  <img src="docs/screenshots/journal-mobile.jpg" width="30%" alt="School diary entry on mobile">
  <img src="docs/screenshots/mood-mobile.jpg" width="30%" alt="Mood calendar on mobile">
</p>

![Charlie Brown’s demo profile and account settings](docs/screenshots/account-desktop.jpg)
