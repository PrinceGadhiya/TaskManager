# TaskSheet

TaskSheet is a Laravel 12 project for task and subtask management.

## Requirements

- PHP 8.2+
- Composer
- Node.js 18+ / npm
- MySQL, SQLite, or another database supported by Laravel
- Git (optional, but recommended)

## Quick Install

1. Clone the repo:

   ```bash
   git clone https://your-repository-url.git
   cd tasksheet
   ```

2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Create the environment file:

   ```bash
   cp .env.example .env
   ```

4. Generate an app key:

   ```bash
   php artisan key:generate
   ```

5. Configure your database in `.env`.

6. Run migrations:

   ```bash
   php artisan migrate
   ```

7. Install frontend dependencies:

   ```bash
   npm install
   ```

8. Build assets for production:

   ```bash
   npm run build
   ```

## Development

Run the local development server:

```bash
php artisan serve
```

If you want live frontend rebuilds, use Vite:

```bash
npm run dev
```

## Useful Commands

- `composer install` — install PHP dependencies
- `php artisan migrate` — run database migrations
- `php artisan migrate:fresh --seed` — reset and seed the database
- `php artisan key:generate` — generate application key
- `npm install` — install JS dependencies
- `npm run dev` — start Vite development server
- `npm run build` — build production assets
- `php artisan test` — run tests

## Notes

- The project includes Tailwind CSS and Vite for frontend assets.
- If you use SQLite, set `DB_CONNECTION=sqlite` and create `database/database.sqlite`.
- For Windows and XAMPP, make sure your PHP CLI path matches the XAMPP PHP version used by the project.

## License

This project is licensed under the MIT license.
