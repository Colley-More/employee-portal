# Aimsoft Company Portal

A comprehensive employee management system built with Laravel, designed to streamline HR operations, task management, and leave request handling.

## Overview

The Aimsoft Company Portal is a web-based application that provides a centralized platform for:
- **Employee Management**: Manage employee profiles, roles, and account information
- **Task Management**: Create, assign, and track tasks for employees and teams
- **Leave Requests**: Submit and manage employee leave/time-off requests
- **Dashboard**: Real-time overview of company activities and employee information
- **Role-Based Access**: Different views and permissions for employees and managers

## Features

### For Employees
- View personal dashboard with assigned tasks and leave balance
- Submit leave requests with approval tracking
- View task assignments and deadlines
- Manage profile information
- Access company announcements and updates

### For Managers
- Oversee team performance and task completion
- Review and approve/reject leave requests
- Assign tasks to team members
- Generate reports and view analytics
- Monitor employee productivity

## Technology Stack

- **Backend**: Laravel (PHP Framework)
- **Frontend**: Blade Templating with Tailwind CSS
- **Database**: SQL-based (configured in `config/database.php`)
- **Build Tool**: Vite for asset compilation
- **Authentication**: Laravel built-in authentication

## Project Structure

```
├── app/
│   ├── Http/Controllers/    # Application controllers
│   ├── Models/              # Eloquent models (User, Task, LeaveRequest)
│   └── Providers/           # Service providers
├── database/
│   ├── migrations/          # Database schema migrations
│   └── factories/           # Model factories for testing
├── resources/
│   ├── views/              # Blade templates
│   ├── css/                # Styling
│   └── js/                 # JavaScript files
├── routes/
│   └── web.php             # Web application routes
└── config/                 # Application configuration
```

## Getting Started

### Requirements
- PHP 8.1+
- Composer
- Node.js and npm
- Database (MySQL, PostgreSQL, or SQLite)

### Installation

1. Install PHP dependencies:
```bash
composer install
```

2. Install JavaScript dependencies:
```bash
npm install
```

3. Create environment configuration:
```bash
cp .env.example .env
```

4. Generate application key:
```bash
php artisan key:generate
```

5. Run database migrations:
```bash
php artisan migrate
```

6. Build frontend assets:
```bash
npm run build
```

7. Start the development server:
```bash
php artisan serve
```

## Database

The application uses Laravel migrations to manage database schema. Key tables include:
- `users` - Employee and manager accounts
- `tasks` - Task assignments and tracking
- `leave_requests` - Leave request submissions and approvals

## Testing

Run the test suite:
```bash
php artisan test
```

## Support

For issues or feature requests, please contact the development team.

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
