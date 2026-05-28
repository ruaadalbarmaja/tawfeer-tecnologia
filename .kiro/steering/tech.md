# Technology Stack

## Backend
- **Framework**: Laravel 12 (PHP ^8.2)
- **Database**: SQLite (default), supports MySQL/PostgreSQL via configuration
- **Authentication**: Laravel's built-in authentication system
- **Testing**: Pest PHP testing framework

## Frontend
- **CSS**: Custom CSS in `resources/css/app.css`
- **JavaScript**: Vanilla JS in `resources/js/website.js` and `resources/js/bootstrap.js`
- **Templating**: Blade templates with Laravel
- **Asset Management**: Likely using Laravel Mix or Vite (based on Laravel 12 defaults)

## Key Dependencies
- **laravel/framework**: ^12.0
- **laravel/tinker**: ^2.10.1 (for REPL)
- **pestphp/pest**: ^4.3 (testing)
- **laravel/pint**: ^1.24 (code style)
- **laravel/sail**: ^1.41 (Docker development)

## Development Tools
- **Code Style**: Laravel Pint for PHP code formatting
- **Testing**: Pest with Laravel plugin
- **Package Manager**: Composer for PHP dependencies

## Common Commands

### Development
```bash
# Start development server
php artisan serve

# Run tests
php artisan test

# Run specific test
php artisan test --filter=TestName

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear
```

### Database
```bash
# Run migrations
php artisan migrate

# Rollback migrations
php artisan migrate:rollback

# Create migration
php artisan make:migration create_table_name

# Run seeders
php artisan db:seed
```

### Code Quality
```bash
# Format PHP code with Pint
./vendor/bin/pint

# Run static analysis (if configured)
./vendor/bin/phpstan analyse
```

### Project Setup
```bash
# Install dependencies
composer install

# Setup environment
cp .env.example .env
php artisan key:generate

# Setup database
touch database/database.sqlite
php artisan migrate
```

## Project Structure Conventions
- Follow Laravel's MVC pattern
- Models in `app/Models/`
- Controllers in `app/Http/Controllers/` with subdirectories for `Admin/` and `Website/`
- Views in `resources/views/` organized by feature
- Routes defined in `routes/web.php`
- Database migrations in `database/migrations/`
- Tests in `tests/` directory