# Detertech

Tech test project for Deter Tech. This project simulates monitoring the weather at security monitoring sites

## Requirements

- PHP 8.3 or later
- Composer
- Node.js and npm

## Setup

From the repository root, enter the Laravel application directory and run its setup script:

```powershell
cd detertech
composer run setup
```

The setup script installs PHP and JavaScript dependencies, creates the local `.env` file, generates an application key, runs database migrations, and builds the frontend assets. The application is configured to use SQLite by default.

To populate the database with sample sites, run this from the `detertech` directory:

```powershell
php artisan db:seed --class=SiteSeeder
```

## Run the application

From the `detertech` directory, start the Laravel development processes:

```powershell
composer run dev
```

This starts the Laravel server, queue listener, and Vite development server. Open [http://localhost:8000](http://localhost:8000) in your browser. Stop the processes with `Ctrl+C`.

## Run tests

From the `detertech` directory:

```powershell
composer test
```
