# Excel Upload System

A PHP-based web application for uploading and processing Excel files with user data. This system allows users to upload Excel files containing user information (name, department, date of birth, blood group) and automatically processes them into a MySQL database.

## Features

- **Excel File Upload**: Support for .xlsx and .xls formats
- **Data Validation**: Validates required fields and date formats
- **Duplicate Prevention**: Checks for existing users before insertion
- **File Management**: Secure file upload with timestamp-based naming
- **Database Integration**: Automatic database schema management with migrations
- **Responsive UI**: Bootstrap-based interface for modern browsers
- **Error Handling**: Comprehensive error reporting and validation

## Requirements

- PHP 8.2 or higher
- MySQL 5.7+ or MariaDB 10.3+
- Apache/Nginx web server
- Composer (for dependency management)

## Installation

### 1. Clone the Repository

```bash
git clone https://github.com/yourusername/excel-upload-system.git
cd excel-upload-system
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Database Setup

1. Create a MySQL database for the project
2. Update the database configuration in `includes/config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'your_username');
define('DB_PASSWORD', 'your_password');
define('DB_NAME', 'your_database_name');
```

### 4. Run Database Migrations

Access the application in your browser and the migrations will run automatically, or run them manually:

```bash
php -r "
require_once 'vendor/autoload.php';
require_once 'includes/config.php';
require_once 'includes/Database.php';
require_once 'includes/MigrationManager.php';
\$migrationManager = new MigrationManager();
\$migrationManager->runMigrations();
"
```

### 5. Set Up Web Server

#### For Apache (with .htaccess support):
Place the project in your web server's document root or configure a virtual host.

#### For Development Server:
```bash
php -S localhost:8000
```

### 6. Configure File Permissions

Ensure the `uploadedExcel` directory is writable by the web server:

```bash
chmod 755 uploadedExcel/
```

## Usage

1. **Access the Application**: Open your browser and navigate to the application URL
2. **Upload Excel File**: Click "Choose File" and select an Excel file
3. **File Requirements**: Excel file should contain columns for:
   - Name
   - Department  
   - Date of Birth (various formats supported)
   - Blood Group
4. **Submit**: Click "Upload and Process" to process the file
5. **View Results**: The system will display success/error messages

## Excel File Format

Your Excel file should have the following columns (case-insensitive):

| Name | Department | Date of Birth | Blood Group |
|------|------------|---------------|-------------|
| John Doe | IT | 1990-01-15 | A+ |
| Jane Smith | HR | 15/01/1985 | B- |

### Supported Date Formats:
- YYYY-MM-DD (2023-12-25)
- DD/MM/YYYY (25/12/2023)  
- MM/DD/YYYY (12/25/2023)
- DD-MM-YYYY (25-12-2023)
- Excel date numbers

### Blood Group:
- Any value is accepted (no validation)

## Project Structure

```
├── assets/
│   ├── css/
│   │   └── style.css          # Custom styles
│   └── js/
│       ├── upload.js          # Client-side validation
│       └── datatable.js       # DataTable functionality
├── includes/
│   ├── config.php             # Database configuration
│   ├── Database.php           # Database connection class
│   ├── Migration.php          # Base migration class
│   ├── MigrationManager.php   # Migration management
│   └── UserDetails.php        # User data model
├── uploadedExcel/             # Uploaded files storage
├── vendor/                    # Composer dependencies
├── index.php                  # Main upload interface
├── process_upload.php         # File processing logic
└── composer.json              # Project dependencies
```

## Security Features

- File type validation (only .xlsx and .xls allowed)
- File size limits (5MB maximum)
- Secure file upload handling
- SQL injection prevention
- Input sanitization

## Troubleshooting

### Common Issues:

1. **"Permission denied" errors**: Check file permissions on `uploadedExcel/` directory
2. **Database connection fails**: Verify database credentials in `config.php`
3. **Composer dependencies missing**: Run `composer install`
4. **Excel file not processing**: Ensure file has required columns with correct headers

### Error Logs:
Check your web server's error log for detailed error information.

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This project is open source and available under the [MIT License](LICENSE).

## Support

If you encounter any issues or have questions, please open an issue on GitHub.

---

**Note**: This is a production-ready application. Make sure to set strong database passwords and configure proper security measures for your production environment.
