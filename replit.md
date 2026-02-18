# Desa Waitii Website

## Overview
A Laravel 9 web application for Desa Waitii village. Features include a homepage with village information, water quality data management (CRUD), and program kerja (work program) pages.

## Project Architecture
- **Framework**: Laravel 9 with PHP 8.2
- **Frontend**: Blade templates with Vite for asset bundling
- **Database**: PostgreSQL (Replit built-in)
- **Server**: `php artisan serve` on port 5000

## Project Structure
- `app/Http/Controllers/AirController.php` - Water quality data CRUD controller
- `app/Models/Air.php` - Air (water) data model
- `resources/views/` - Blade templates
- `resources/views/layouts/default.blade.php` - Main layout
- `resources/views/dataair/` - Water data views (index, create, edit)
- `resources/css/app.css` - Main stylesheet
- `config/database.php` - Database config (reads from PGHOST, PGUSER, etc.)
- `public/images/` - Public image assets

## Key Routes
- `/` - Home page
- `/dataair` - Water quality data listing (CRUD)
- `/dataset` - Dataset page
- `/proker` - Program Kerja
- `/proker/mangrove` - Mangrove program
- `/proker/arabiman` - Arabiman program

## Environment
- Database connection configured via Replit's PostgreSQL env vars (PGHOST, PGPORT, PGUSER, PGPASSWORD, PGDATABASE)
- DB_CONNECTION set to `pgsql`
- APP_KEY, APP_ENV, and other Laravel settings via environment variables
- TrustProxies middleware configured to trust all proxies for Replit's proxy setup

## Development
- Build assets: `npm run build`
- Run server: `php artisan serve --host=0.0.0.0 --port=5000`
- Run migrations: `php artisan migrate`
