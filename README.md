# IT Skill Finder API

Laravel API for user authentication and IT skill assessments. Authentication uses JWT.

## Requirements

- PHP 8.3 or later
- Composer

## Local setup

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate
php artisan serve
```

The API uses SQLite by default. Set `DB_DATABASE` in `.env` to use a different database.

Set `ADMIN_EMAIL` and a unique `ADMIN_PASSWORD` of at least 12 characters in `.env` before running `php artisan db:seed`. The database seeder creates or updates that account with the `admin` role.

## Swagger UI

Open [http://localhost:8000/api/documentation](http://localhost:8000/api/documentation) while the development server is running. The UI uses Swagger UI 5, OpenAPI 3.1, dark mode, operation sorting, and endpoint filtering.

In development, the OpenAPI document is regenerated on each request. For production, generate it during deployment:

```powershell
php artisan l5-swagger:generate
```

## Authentication endpoints

| Method | Path | Purpose |
| --- | --- | --- |
| `POST` | `/api/auth/register` | Create an account and issue a JWT |
| `POST` | `/api/auth/login` | Authenticate and issue a JWT |
| `POST` | `/api/auth/refresh` | Refresh a JWT |
| `GET` | `/api/auth/me` | Get the authenticated user |
| `PATCH` | `/api/auth/me` | Update your name, email, or university |
| `PUT` | `/api/auth/me/password` | Change password after confirming the current password |
| `POST` | `/api/auth/logout` | Invalidate the current JWT |

Use the issued token as a bearer token for protected endpoints. Profile updates cannot change account roles. Changing an email address clears its verification timestamp.
