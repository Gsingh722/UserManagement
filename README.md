# User Management System

A modern user management system built with Laravel, React, and Inertia.js. Manage users with role-based access control through a clean, responsive interface.

## Features

- **User Management**: Create, edit, delete, and list users
- **Role-Based Access**: Assign multiple roles to users
- **Search & Filter**: Find users by name, email, or address
- **Automatic Password Generation**: Secure random passwords
- **Form Validation**: Client and server-side validation
- **Modern UI**: Clean, responsive design

## Quick Start

### Prerequisites

- PHP 8.2+
- Composer
- Node.js 18+
- MySQL 8.0+ or PostgreSQL 13+

### Installation

1. **Clone and install dependencies**
   ```bash
   git clone <repository-url>
   cd user-management
   composer install
   npm install
   ```

2. **Setup environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Configure database in `.env`**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=user_management
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

4. **Setup database**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

5. **Start the application**
   ```bash
   composer run dev
   ```

6. **Access the application**
   - URL: `http://localhost:8000`
   - Admin login: `admin@mailinator.com` / `admin@123`

## Environment Variables

### Required Variables

```env
APP_NAME="User Management System"
APP_ENV=local
APP_KEY=base64:your-generated-key
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=user_management
DB_USERNAME=your_username
DB_PASSWORD=your_password

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

SESSION_DRIVER=file
CACHE_DRIVER=file
QUEUE_CONNECTION=sync
```

## Usage

### User Management

- **View Users**: Navigate to `/users`
- **Create User**: Click "Add New User" button
- **Edit User**: Click "Edit" button on any user row
- **Delete User**: Click "Delete" button (with confirmation)
- **Search Users**: Use the search box
- **Filter by Role**: Use the role dropdown

### User Fields

- **Name**: User's full name (required)
- **Email**: Email address (required, unique)
- **Address**: User's address (optional)
- **Roles**: User roles (at least one required)

## Database Structure

### Users Table
- `id` - Primary key
- `name` - User's full name
- `email` - Email address (unique)
- `address` - User's address
- `password` - Hashed password
- `created_at` / `updated_at` - Timestamps

### Roles Table
- `id` - Primary key
- `name` - Role name
- `created_at` / `updated_at` - Timestamps

### Role-User Pivot Table
- `role_id` - Foreign key to roles table
- `user_id` - Foreign key to users table

## API Routes

### User Management
- `GET /users` - List all users
- `GET /users/create` - Show create user form
- `POST /users` - Store new user
- `GET /users/{id}/edit` - Show edit user form
- `PUT /users/{id}` - Update user
- `DELETE /users/{id}` - Delete user

### Authentication
- `GET /login` - Show login form
- `POST /login` - Authenticate user
- `POST /logout` - Logout user

## Troubleshooting

### Common Issues

1. **Port Already in Use**
   ```bash
   sudo lsof -ti:8000 | xargs kill -9
   ```

2. **Database Connection Issues**
   - Verify database credentials in `.env`
   - Ensure database server is running

3. **Permission Issues**
   ```bash
   chmod -R 755 storage bootstrap/cache
   ```

4. **Clear Caches**
   ```bash
   php artisan optimize:clear
   ```

## Development Commands

```bash
# Clear all caches
php artisan optimize:clear

# View routes
php artisan route:list

# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Build assets for production
npm run build
```

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
