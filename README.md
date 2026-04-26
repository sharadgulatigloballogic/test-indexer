# PHP Test Project

A modern PHP project with clean architecture, dependency management, and comprehensive testing.

## Features

- **Modern PHP 8.1+** with strict types and PSR-12 coding standards
- **Composer** for dependency management and autoloading
- **Monolog** for structured logging
- **PHPUnit** for unit testing
- **Environment configuration** with dotenv
- **RESTful API** structure with proper routing
- **User management system** with CRUD operations
- **Year-based user filtering** (similar to the Java Spring Boot example)

## Project Structure

```
├── config/          # Configuration files
├── public/          # Web-accessible files
│   └── index.php    # Application entry point
├── src/             # Application source code
│   ├── Controllers/ # HTTP request handlers
│   ├── Models/      # Data models
│   └── Services/    # Business logic
├── tests/           # Unit tests
├── logs/            # Application logs (created automatically)
├── composer.json    # Dependencies and autoloading
├── phpunit.xml      # PHPUnit configuration
└── .env.example     # Environment variables template
```

## Installation

1. **Clone or create the project directory**

2. **Install dependencies:**
   ```bash
   composer install
   ```

3. **Set up environment:**
   ```bash
   cp .env.example .env
   # Edit .env with your configuration
   ```

4. **Create logs directory:**
   ```bash
   mkdir -p logs
   ```

## Running the Application

### Development Server
```bash
# Using PHP built-in server
php -S localhost:8080 -t public/

# The API will be available at http://localhost:8080
```

### Production
Configure your web server to point to the `public/` directory.

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/` | API information and available endpoints |
| GET | `/users` | Get all users |
| GET | `/users/{id}` | Get user by ID |
| POST | `/users` | Create new user |
| PUT | `/users/{id}` | Update user |
| DELETE | `/users/{id}` | Delete user |

### Special Features

The User model includes a method to check if a user was created within the last year:
- `User::isCreatedWithinLastYear()` - returns boolean
- `UserService::getActiveUsersCreatedInLastYear()` - filters active users created in the last year

## Testing API

### Get all users
```bash
curl http://localhost:8080/users
```

### Get active users created in last year
```bash
# This functionality is available through the UserService
# You can extend the API routing to expose this endpoint
```

### Create a user
```bash
curl -X POST http://localhost:8080/users \
  -H "Content-Type: application/json" \
  -d '{
    "username": "newuser",
    "email": "newuser@example.com",
    "fullName": "New User"
  }'
```

### Update a user
```bash
curl -X PUT http://localhost:8080/users/1 \
  -H "Content-Type: application/json" \
  -d '{
    "username": "updateduser",
    "email": "updated@example.com",
    "fullName": "Updated User"
  }'
```

## Running Tests

```bash
# Run all tests
composer test

# Or directly with PHPUnit
vendor/bin/phpunit

# Run tests with coverage (if xdebug is enabled)
vendor/bin/phpunit --coverage-html coverage/
```

## Code Quality

```bash
# Check coding standards
composer check-style

# Fix coding standards
composer fix-style
```

## Development

### Adding New Features

1. **Models**: Add new data models in `src/Models/`
2. **Services**: Add business logic in `src/Services/`
3. **Controllers**: Add HTTP handlers in `src/Controllers/`
4. **Tests**: Add unit tests in `tests/`

### Environment Variables

Copy `.env.example` to `.env` and configure:

- `APP_ENV`: application environment (development/production)
- `APP_DEBUG`: enable/disable debug mode
- `LOG_LEVEL`: logging level (debug/info/warning/error)

## Example: Year-based User Filtering

This project demonstrates the same concept as the Java Spring Boot example - filtering users created within the last year:

```php
// In UserService.php
public function getActiveUsersCreatedInLastYear(): array
{
    return array_values(array_filter(
        $this->users,
        fn(User $user) => $user->isActive() && $user->isCreatedWithinLastYear()
    ));
}

// In User.php
public function isCreatedWithinLastYear(): bool
{
    $oneYearAgo = new DateTime('-1 year');
    return $this->createdAt > $oneYearAgo;
}
```

## Dependencies

- **PHP 8.1+**: Modern PHP features and performance
- **Monolog**: Structured logging
- **vlucas/phpdotenv**: Environment configuration
- **PHPUnit**: Unit testing framework
- **PHP_CodeSniffer**: Code quality and standards

## License

MIT License