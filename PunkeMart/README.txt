PunkéMart — Group Project
 
Project Overview

PunkéMart is a PHP and MySQL e-commerce website developed using the MVC architecture. The application uses a centralized router, shared configuration, and common navigation.

Installation Instructions

1. Extract the project into the XAMPP `htdocs` directory.
2. Start Apache and MySQL using the XAMPP Control Panel.
3. Open phpMyAdmin.
4. Create the `punkemart_inventory_and_orders` database if it does not already exist.
5. Import the included SQL database file.
6. Verify the database connection settings in `config/DBConfig.php`.
7. Open the project's `public/index.php` file through localhost.

Application Architecture

- `app/controllers/` — Handles application requests.
- `app/models/` — Handles database operations.
- `app/views/` — Displays application pages.
- `app/views/partials/` — Contains shared navigation and footer.
- `config/` — Contains configuration and database connection files.
- `includes/` — Contains reusable helper functions.
- `public/` — Contains the centralized router and browser-accessible assets.
- `logs/` — Contains application error logs.

Application Routes

All application pages are accessed through `public/index.php` using the `page` query parameter.

- `?page=home`
- `?page=shop`
- `?page=cart`
- `?page=checkout`
- `?page=login`
- `?page=admin`
- `?page=orders`
- `?page=customers`
- `?page=inventory`
- `?page=reorder`

Implemented Features

- MVC folder organization
- Centralized application configuration
- Switch-based routing
- Shared navigation and footer
- Product catalog
- Shopping cart using localStorage
- Checkout and order processing
- Customer management
- Order management
- Inventory management
- Inventory reorder management

Remaining Authentication Tasks

- Implement user login and credential verification.
- Implement session-based authentication.
- Implement role-based authorization.
- Protect administrative GET and POST requests.
- Implement logout functionality.
- Update shared navigation based on the authenticated user's role.

TODO comments have been included in the relevant files to identify where authentication should be implemented.

Development Notes

- Use the centralized router for all application navigation.
- Use the path constants defined in `config/bootstrap.php`.
- Do not create additional standalone public PHP pages.
- JavaScript files use automatic cache busting to load updated scripts.
- Application errors are recorded in `logs/app_errors.log`.
- Checkout is a simulation and does not process real payments.
- Administrative routes are not yet protected by authentication.
- PHP error display should be disabled before deployment.

ADMIN PAGES PASSWORD:

PunkeAdmin01