# Emergency Alert System

## Project Description

The Emergency Alert System is a web-based platform designed to help Barangay officials and Bureau of Fire Protection (BFP) personnel organize and distribute important emergency announcements to the community. It allows authorized users to create, update, and publish alerts about potential hazards, fire incidents, severe weather conditions, and other situations that may affect public safety. Through the system, residents can easily access published announcements and stay informed about possible risks and emergencies. It also manages the different stages of an alert, starting from its preparation and publication until it is marked as expired or cancelled. By providing an organized way to handle emergency announcements, the system aims to make important information more accessible, improve the distribution of emergency updates, and promote awareness and preparedness within the community. The main users are Barangay and BFP personnel, who manage the alerts, and residents, who view the published announcements. The alert workflow follows the process of Draft, Published, and Expired or Cancelled, which is intended for simulation purposes only.

## Developers

- Kurt Adrian T. Valeza - Programmer
- Zaira Brozula - Project Analyst
- Ronald Bombase - Backend Developer
- Kim Monterolla -Database Designer

Course: CC106 | Program/Year/Block: [BSIS/3/B]

## Features

User authentication, role-based access, emergency alert management (create, view, update, and delete), alert status tracking, recipient acknowledgments, and dashboard summaries.

## Requirements

- PHP 8.3 or newer, subject to composer.json requirements
- Composer 2
- MySQL or compatible database supported by the project
- Node.js and npm compatible with package.json (if frontend assets require them)
- Git
- Laravel Herd (optional) or another compatible PHP environment

## Local Installation

### 1. Clone the repository

```bash
git clone https://github.com/USERNAME/REPOSITORY-NAME.git
cd REPOSITORY-NAME
```

Replace the placeholders with the actual repository details.

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Create the environment configuration

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Windows Command Prompt:

```cmd
copy .env.example .env
```

macOS/Linux:

```bash
cp .env.example .env
```

### 4. Generate the application key

```bash
php artisan key:generate
```

### 5. Configure the database

Start MySQL using your local database service (for example, XAMPP). Create an empty database named `project_db` using phpMyAdmin or another MySQL client. Edit `.env`:

```dotenv
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=group3_emergency_alert
DB_USERNAME=root
DB_PASSWORD=
```

Use your actual local credentials and port. The blank password is only an example for a local development environment. Set APP_URL to your Herd site URL if using Herd.

### 6. Initialize the database

For projects using complete migrations:

```bash
php artisan migrate
```

If the project includes working seeders, run:

```bash
php artisan db:seed
```

For projects using an SQL dump instead, import the documented sanitized SQL file into the empty database using phpMyAdmin. Do not also run migrations that create the same tables. Developers must specify the actual supported method and remove the unused alternative.

### 7. Install frontend dependencies and build assets

If the project uses npm and Vite:

```bash
npm install
npm run build
```

If a committed package-lock.json is available, `npm ci` may be used instead of `npm install`. For live frontend development, run `npm run dev` in a separate terminal instead of building assets.

### 8. Create the storage link (if required)

```bash
php artisan storage:link
```

Required only if the application serves files from the public storage disk.

### 9. Run the application

```bash
php artisan serve
```

Open http://127.0.0.1:8000 in your browser. Keep the terminal running.

Alternatively, if using Laravel Herd, park or link the project in Herd and open the assigned `.test` URL. Running `php artisan serve` is not necessary when Herd is serving the application.

## Test Accounts

BFP / Barangay Account

Role: BFP/Barangay - (manages and publishes fire-related alerts and other emergency announcements, creates, manages, and publishes emergency alerts and community)
Email: bfp.barangay@gmail.com
Password: 12345678

Recipient Account

Role: Recipient (views published emergency alerts and announcements to stay informed about possible hazards and emergencies).
Email: valezakurtadrian@gmail.com
Password: 12345678

Note: These are sample test credentials for demonstration. Create the corresponding accounts in your system before using them to log in.


## Screenshots

![Login page] <img width="1067" height="527" alt="Screenshot 2026-12-10 131124" src="https://github.com/user-attachments/assets/bcab8997-a0e2-4ac0-9df6-a63a35069ce4" />

![Dashboard] <img width="1070" height="662" alt="Screenshot 2026-12-10 131806" src="https://github.com/user-attachments/assets/157ac69c-6b75-4f70-ac4b-9bf95f306c3c" />

![Record listing] <img width="1085" height="513" alt="Screenshot 2026-12-10 131831" src="https://github.com/user-attachments/assets/3dd41ee6-b2c3-496d-8de4-79c3987708b3" />


## Troubleshooting

| Problem                           | Solution                                                                         |
| --------------------------------- | -------------------------------------------------------------------------------- |
| Missing vendor/autoload.php       | Run composer install.                                                            |
| No application encryption key     | Create .env and run php artisan key:generate.                                    |
| Database connection refused       | Start MySQL and verify host and port.                                            |
| Access denied for database user   | Check local database credentials.                                                |
| Unknown database                  | Create the database named in .env.                                               |
| Table not found                   | Complete the documented database initialization.                                 |
| Vite manifest not found           | Run npm install and npm run build, if using Vite.                                |
| Configuration changes not applied | Run php artisan config:clear.                                                    |
| Internal server error             | Inspect storage/logs/laravel.log locally; do not publish sensitive log contents. |

## Verification

After installation, verify login (if implemented), create a sample record, view it, update it, delete it, and confirm that validation and access restrictions work.

## Known Limitations

[Document incomplete features or known issues honestly.]

## Acknowledgments

[Credit templates, libraries, and external assets used, including relevant licenses.]
