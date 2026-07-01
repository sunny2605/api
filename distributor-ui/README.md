# Distributor Management System

A complete PHP-based distributor management system with MySQL database integration.

## Features

- Add new distributors
- View all distributors in a table format
- Edit existing distributor information
- Delete distributors
- Form validation (client-side and server-side)
- Responsive design with modern UI

## Files Included

1. **db_config.php** - Database connection configuration
2. **create_table.sql** - SQL script to create the database and table
3. **index.html** - Add distributor form page
4. **style.css** - Styling for all pages
5. **add_distributor.php** - Backend logic to add distributors
6. **view_distributors.php** - Display all distributors
7. **edit_distributor.php** - Edit existing distributor
8. **delete_distributor.php** - Delete a distributor
9. **result.php** - Display success/error messages

## Setup Instructions

### 1. Install Required Software

Make sure you have the following installed:
- PHP (7.4 or higher recommended)
- MySQL/MariaDB
- Apache/Nginx web server (or use PHP built-in server)

### 2. Create Database and Table

Run the SQL script to create the database and table:

```bash
mysql -u root -p < create_table.sql
```

Or manually:
1. Open phpMyAdmin or MySQL command line
2. Run the commands from `create_table.sql`

### 3. Configure Database Connection

Edit `db_config.php` and update the database credentials:

```php
$host = "localhost";
$dbname = "distributor_db";
$username = "root";
$password = "your_password";
```

### 4. Start the Application

#### Option A: Using PHP Built-in Server

```bash
cd distributor-ui
php -S localhost:8000
```

Then open your browser and navigate to: `http://localhost:8000`

#### Option B: Using Apache/XAMPP/WAMP

1. Copy the `distributor-ui` folder to your web server's document root
   - XAMPP: `htdocs/`
   - WAMP: `www/`
   - Apache: `/var/www/html/`

2. Open your browser and navigate to: `http://localhost/distributor-ui`

## Database Schema

The `distributors` table includes the following fields:

- `id` - Auto-increment primary key
- `company_name` - Name of the distributor company
- `contact_person` - Contact person name
- `email` - Email address (unique)
- `phone` - Phone number (10 digits)
- `address` - Full address
- `city` - City name
- `state` - State name
- `pincode` - PIN code (6 digits)
- `product_category` - Product category
- `created_at` - Timestamp when record was created
- `updated_at` - Timestamp when record was last updated

## Validation Rules

- All fields marked with * are required
- Email must be in valid format
- Phone number must be exactly 10 digits
- Pincode must be exactly 6 digits
- Email must be unique in the database

## Security Features

- Prepared statements to prevent SQL injection
- HTML entity encoding to prevent XSS attacks
- Server-side validation in addition to client-side validation
- Confirmation dialog before deletion

## Customization

You can customize the following:

1. **Product Categories** - Edit the dropdown options in `index.html` and `edit_distributor.php`
2. **Styling** - Modify `style.css` to change colors, fonts, and layout
3. **Form Fields** - Add or remove fields in the HTML forms and update the database schema accordingly

## Troubleshooting

### Connection Failed Error
- Check if MySQL server is running
- Verify database credentials in `db_config.php`
- Ensure the database `distributor_db` exists

### Table Doesn't Exist
- Run the `create_table.sql` script
- Check if you're using the correct database name

### Permission Denied
- Ensure the web server has read/write permissions to the files
- Check MySQL user permissions

## License

This project is open source and available for free use.
