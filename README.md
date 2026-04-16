# PAWS

PAWS is a Laravel 11 web app for managing pets, with authentication and a dashboard for CRUD operations.

## Requirements

- PHP 8.2+
- Composer 2+
- Node.js 18+ and `pnpm` (or `npm`)
- SQLite (default setup) or MySQL

## Run Locally

1. Clone the project and go to the project folder:

   ```bash
   cd paws
   ```

2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Install frontend dependencies:

   ```bash
   pnpm install
   ```

   If you do not use `pnpm`, run:

   ```bash
   npm install
   ```

4. Create environment file:

   ```bash
   cp .env.example .env
   ```

   On Windows PowerShell:

   ```powershell
   Copy-Item .env.example .env
   ```

5. Generate app key:

   ```bash
   php artisan key:generate
   ```

6. Ensure the SQLite database file exists:

   ```bash
   touch database/database.sqlite
   ```

   On Windows PowerShell:

   ```powershell
   if (!(Test-Path database/database.sqlite)) { New-Item -Path database/database.sqlite -ItemType File | Out-Null }
   ```

7. Run migrations and seed data:

   ```bash
   php artisan migrate --seed
   ```

8. Start the app:

   Terminal 1:

   ```bash
   php artisan serve
   ```

   Terminal 2:

   ```bash
   pnpm run dev
   ```

9. Open the app:
   `http://127.0.0.1:8000`

## Default Seeded Login

If you ran `php artisan migrate --seed`, use:

- Email: `test@example.com`
- Password: `password`

## Useful Commands

- Run tests: `php artisan test`
- Rebuild database: `php artisan migrate:fresh --seed`
- Build frontend assets: `pnpm run build`
- Run Laravel + Vite together (single command): `composer run dev`

## Optional: Use MySQL Instead of SQLite

Update your `.env` values:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

Then run:

```bash
php artisan migrate --seed
```

## Troubleshooting

- `Vite manifest not found`: run `pnpm run dev` (development) or `pnpm run build` (production build).
- `No application encryption key has been specified`: run `php artisan key:generate`.
- `Database file at path ... does not exist`: create `database/database.sqlite` and re-run migrations.
