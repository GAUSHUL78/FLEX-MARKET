# FlexMarket

FlexMarket is a modern, flexible e-commerce platform built with PHP and MySQL. This lightweight yet powerful marketplace solution demonstrates:

- PHP backend development
- MySQL database integration
- Responsive frontend design with HTML and CSS
- Client-side interactivity with JavaScript
- Form handling and validation
- AJAX requests

## Project Structure

```
/
├── actions/                  # PHP action scripts
│   ├── add_product.php       # Handles adding new products
│   ├── get_products.php      # AJAX endpoint for retrieving products
│   └── submit_contact.php    # Handles contact form submissions
├── config/
│   └── database.php          # Database connection configuration
├── css/
│   └── style.css             # Main stylesheet
├── database/
│   └── setup.sql             # SQL script to set up the database
├── js/
│   ├── script.js             # Main JavaScript file
│   └── contact.js            # Contact form JavaScript
├── index.php                 # Homepage
├── products.php              # Products page
├── contact.php               # Contact page
└── README.md                 # This file
```

## Setup Instructions

### Prerequisites

- Web server (Apache/Nginx)
- PHP 7.0 or higher
- MySQL 5.7 or higher
- Web browser

### Installation

1. **Set up a local web server environment**
   - You can use XAMPP, WAMP, MAMP, or any other local development environment that includes PHP and MySQL.

2. **Clone or download this project**
   - Place the project files in your web server's document root (e.g., `htdocs` for XAMPP).

3. **Create the database**
   - Open phpMyAdmin or your preferred MySQL client.
   - Create a new database named `php_project` or use the provided SQL script.
   - Import the `database/setup.sql` file to create the necessary tables and sample data.

4. **Configure the database connection**
   - Open `config/database.php`.
   - Update the database credentials if needed (username, password, etc.).

5. **Access the website**
   - Open your web browser and navigate to the project (e.g., `http://localhost/php/`).

## Features

- **Home Page**: Displays a welcome message and allows users to view products via AJAX.
- **Products Page**: Shows all products from the database and provides a form to add new products.
- **Contact Page**: Includes a contact form that stores messages in the database.

## Development Notes

- The project uses PDO for database connections to prevent SQL injection.
- JavaScript is used for AJAX requests and form validation.
- The design is responsive and works on mobile devices.
- CSS is organized for easy customization.

## Extending the Project

Here are some ideas to extend this project:

1. Add user authentication (login/register).
2. Implement an admin panel to manage products and view contact submissions.
3. Add image upload functionality for products.
4. Implement a shopping cart system.
5. Add pagination for product listings.

## License

This project is open-source and available for personal and educational use.

## Acknowledgements

This project was created as a simple demonstration of PHP and MySQL integration with frontend technologies.