# Emergency Alert System

A web-based Emergency Alert System developed using Laravel 13 and MySQL. The application allows authorized senders to create, manage, review, and publish emergency alerts, while recipients can view published alerts and acknowledge receipt.

## Project Overview

The Emergency Alert System provides a centralized platform for distributing simulated emergency announcements to intended recipients.

It helps authorized users manage emergency alert information and allows recipients to acknowledge alerts through the application.

## User Roles

The system has two user roles:

### 1. Authorized Sender

The Authorized Sender can:

- Log in and log out.
- View the sender dashboard and alert statistics.
- Create emergency alerts.
- View and manage alerts.
- Edit existing alerts.
- Review alerts.
- Publish reviewed alerts.
- Cancel alerts.
- Delete alerts.
- View alert details and activity information.

### 2. Recipient

The Recipient can:

- Log in and log out.
- View the recipient dashboard.
- View available published emergency alerts.
- Open and read alert details.
- Acknowledge published alerts.
- View acknowledgment status.
- View acknowledgment history.

## System Features

- User authentication using Laravel session authentication.
- Two-role access control: Authorized Sender and Recipient.
- Emergency alert creation and management.
- Alert review and publishing workflow.
- Alert cancellation.
- Alert expiration handling.
- Recipient acknowledgment functionality.
- Prevention of duplicate acknowledgments for the same alert and recipient.
- Alert event tracking and activity records.
- Sender dashboard with alert statistics.
- Recipient dashboard with acknowledgment statistics.
- Input validation and CSRF protection.
- Database relationships using Laravel Eloquent.
- Soft deletion support for alerts.

## Alert Lifecycle

The system supports the following alert statuses:

| Status | Description |
|---|---|
| Draft | Alert has been created but is not yet reviewed. |
| Reviewed | Alert has passed the review stage. |
| Published | Alert has been published and is available to recipients. |
| Expired | Alert has reached its expiration date. |
| Cancelled | Alert has been cancelled. |

Published alerts can be acknowledged by recipients.

## Technologies Used

- PHP 8.3+
- Laravel 13
- MySQL
- Composer
- HTML
- CSS
- JavaScript
- Bootstrap 5-based interface

## System Requirements

Before installing the application, make sure the following are available:

- PHP 8.3 or higher.
- Composer.
- MySQL 8+ or a compatible MariaDB installation.
- Apache and MySQL through XAMPP, or another compatible local development environment.
- Required PHP extensions, including OpenSSL, PDO MySQL, and Mbstring.
- A web browser.
- Visual Studio Code or another code editor (optional).

Node.js is not required for the current project setup because the project does not include a `package.json` frontend build configuration.

## Installation Guide

### Step 1: Download or Clone the Repository

Clone the repository:

```bash
git clone YOUR_GITHUB_REPOSITORY_URL
```

Or download the repository as a ZIP file and extract it.

Open the project folder in Visual Studio Code.

### Step 2: Install Composer Dependencies

Open the terminal inside the project directory and run:

```bash
composer install
```

This installs the Laravel dependencies listed in `composer.lock`.

### Step 3: Create the Environment File

Copy the example environment file:

**Windows PowerShell:**

```powershell
Copy-Item .env.example .env
```

### Step 4: Generate the Application Key

Run:

```bash
php artisan key:generate
```

### Step 5: Create a MySQL Database

1. Open XAMPP.
2. Start Apache and MySQL.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Create a new empty database.

Example database name:

```text
emergency_alert_system
```

You may use another database name as long as it matches the `.env` configuration.

### Step 6: Configure the Database Connection

Open the `.env` file and update the database settings:

```ini
APP_NAME="Emergency Alert System"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=emergency_alert_system
DB_USERNAME=root
DB_PASSWORD=
```

Use the actual MySQL username and password configured on your computer.

Do not upload the `.env` file to GitHub.

### Step 7: Run the Database Migrations

Run:

```bash
php artisan config:clear
php artisan migrate
```

The migrations automatically create the required database tables.

The main database tables include:

| Table | Purpose |
|---|---|
| users | Stores user accounts and roles. |
| alerts | Stores emergency alert information. |
| acknowledgments | Stores recipient acknowledgment records. |
| alert_events | Stores alert activity and status changes. |
| password_reset_tokens | Supports password reset token storage. |
| sessions | Stores application sessions. |

The alerts table also supports soft deletion through the `deleted_at` column.

### Step 8: Create User Accounts

The application does not automatically create demo accounts or provide a public registration page.

Create the initial accounts using Laravel Tinker.

Run:

```bash
php artisan tinker
```

Create an Authorized Sender account:

```php
\App\Models\User::create([
    'name' => 'Authorized Sender',
    'email' => 'sender@example.com',
    'password' => 'ChangeThisPassword123!',
    'role' => 'authorized_sender',
]);
```

Create a Recipient account:

```php
\App\Models\User::create([
    'name' => 'Emergency Recipient',
    'email' => 'recipient@example.com',
    'password' => 'ChangeThisPassword123!',
    'role' => 'recipient',
]);
```

Replace the example names, email addresses, and passwords with your own account information.

The password is automatically hashed by Laravel through the User model.

To exit Tinker:

```php
exit
```

Keep the account credentials private and do not publish real passwords in the repository.

### Step 9: Start the Laravel Development Server

Run:

```bash
php artisan serve
```

The application will normally be available at:

```text
http://127.0.0.1:8000
```

### Step 10: Log In to the Application

Open the application in your browser:

```text
http://127.0.0.1:8000/login
```

Sign in using the account credentials created in Step 8.

Use the Authorized Sender account to manage emergency alerts and the Recipient account to view and acknowledge published alerts.

## Application Routes

The following are the main application routes:

| Method | URL | Access | Description |
|---|---|---|---|
| GET | `/login` | Guest | Displays the login page. |
| POST | `/login` | Guest | Processes login credentials. |
| POST | `/logout` | Authenticated users | Logs out the current user. |
| GET | `/dashboard` | Authenticated users | Redirects to the alerts page. |
| GET | `/alerts` | Authenticated users | Displays available alerts. |
| GET | `/alerts/create` | Authorized Sender | Displays the alert creation form. |
| POST | `/alerts` | Authorized Sender | Creates an alert. |
| GET | `/alerts/{alert}/edit` | Authorized Sender | Displays the alert editing form. |
| PUT | `/alerts/{alert}` | Authorized Sender | Updates an alert. |
| PATCH | `/alerts/{alert}/review` | Authorized Sender | Reviews an alert. |
| PATCH | `/alerts/{alert}/publish` | Authorized Sender | Publishes an alert. |
| PATCH | `/alerts/{alert}/cancel` | Authorized Sender | Cancels an alert. |
| DELETE | `/alerts/{alert}` | Authorized Sender | Deletes an alert. |
| POST | `/alerts/{alert}/acknowledge` | Recipient | Acknowledges an alert. |
| GET | `/alerts/{alert}` | Authenticated users | Displays alert details. |

## Database Relationships

The application uses Laravel Eloquent relationships.

### Users

- A user can create multiple alerts through the `alertsSent()` relationship.
- A recipient can have multiple acknowledgment records through `acknowledgments()`.
- A user can have multiple alert event records through `alertEvents()`.

### Alerts

- Each alert belongs to an Authorized Sender.
- An alert can have multiple acknowledgment records.
- An alert can have multiple event records.

### Acknowledgments

- Each acknowledgment belongs to an alert.
- Each acknowledgment belongs to a recipient.
- The combination of `alert_id` and `recipient_id` must be unique.

### Alert Events

- Each event belongs to an alert.
- Each event may be associated with a user.
- Event records store event types, previous status, new status, and descriptions.

## Testing

To execute the project's automated tests, run:

```bash
php artisan test
```

Make sure the required PHP extensions and test environment are properly configured.

## Troubleshooting

**1. PHP version error**

Make sure the PHP CLI version is 8.3 or higher and compatible with Laravel 13.

Check the installed version:

```bash
php -v
```

**2. Could not find driver**

Enable the required PDO database extension, particularly `pdo_mysql`, in the active PHP configuration.

**3. Unknown database**

Make sure the database exists and the database name in `.env` matches the created MySQL database.

**4. Access denied for user**

Check the MySQL username and password in `.env`.

**5. No application encryption key**

Run:

```bash
php artisan key:generate
```

**6. Class not found**

Run:

```bash
composer dump-autoload
```

**7. Configuration changes are not reflected**

Run:

```bash
php artisan config:clear
```

## Security Reminders

- Never upload the `.env` file.
- Never publish passwords or application keys.
- Do not upload unnecessary generated dependencies such as `vendor/`.
- Use strong passwords for user accounts.
- Use synthetic data for demonstrations and testing.
- Keep the application in local development mode when testing locally.

## Project Developers

1. John Lorie Morales
2. Renaldo Tavera Rosario
3. Rona Mae Castor
4. Nestle Ann B Sales

## License

This project is licensed under the MIT License, as specified in the project Composer configuration.
