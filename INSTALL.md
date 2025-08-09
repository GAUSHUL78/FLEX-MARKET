# Installation Guide

This guide will help you set up FlexMarket on your local machine.

## Prerequisites

Before you begin, make sure you have the following installed:

- A web server (Apache, Nginx, etc.)
- PHP 7.0 or higher
- MySQL 5.7 or higher
- A web browser

## Step 1: Set Up a Local Development Environment

If you don't already have a local development environment, you can use one of these popular options:

- [XAMPP](https://www.apachefriends.org/index.html) (Windows, macOS, Linux)
- [WAMP](https://www.wampserver.com/en/) (Windows)
- [MAMP](https://www.mamp.info/) (macOS)
- [LAMP](https://ubuntu.com/server/docs/lamp-applications) (Linux)

Follow the installation instructions for your chosen environment.

## Step 2: Clone or Download the Project

1. Download the project files or clone the repository.
2. Place the project folder in your web server's document root:
   - For XAMPP: `C:\xampp\htdocs\flexmarket`
   - For WAMP: `C:\wamp64\www\flexmarket`
   - For MAMP: `/Applications/MAMP/htdocs/flexmarket`

## Step 3: Set Up the Database

### Option 1: Using the Initialization Script

1. Start your web server and MySQL services.
2. Open your web browser and navigate to the database initialization script:
   ```
   http://localhost/flexmarket/database/init_db.php
   ```
3. The script will create the database, tables, and sample data automatically.

### Option 2: Manual Setup

1. Start your web server and MySQL services.
2. Open phpMyAdmin (usually at `http://localhost/phpmyadmin`).
3. Create a new database named `flexmarket`.
4. Select the new database and click on the "Import" tab.
5. Choose the file `database/setup.sql` from the project folder and click "Go".

## Step 4: Configure Database Connection

If your MySQL setup uses different credentials than the default:

1. Open `config/database.php`.
2. Update the following variables with your MySQL credentials:
   ```php
   $host = 'localhost';      // Usually 'localhost'
   $db_name = 'php_project'; // The database name
   $username = 'root';       // Your MySQL username
   $password = '';           // Your MySQL password
   ```

## Step 5: Access the Website

1. Open your web browser.
2. Navigate to the project:
   ```
   http://localhost/php/
   ```
3. You should see the homepage of the PHP MySQL Project.

## Troubleshooting

### Database Connection Issues

- Verify that your MySQL server is running.
- Check that the database credentials in `config/database.php` are correct.
- Make sure the `php_project` database exists.

### Page Not Found Errors

- Ensure that the project files are in the correct directory.
- Check that your web server is running.
- Verify that PHP is properly configured with your web server.

### PHP Errors

- Check your web server's error logs for detailed error messages.
- Ensure that you have the required PHP extensions enabled (PDO, PDO_MySQL).

## Next Steps

After successful installation, you can:

1. Browse the website and explore its features.
2. Add new products through the Products page.
3. Submit contact messages through the Contact page.
4. Modify the code to customize the project according to your needs.

Refer to the `README.md` file for more information about the project structure and features.