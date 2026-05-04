# Home Care Service Provider

Home Care is a comprehensive web-based platform designed to bridge the gap between household service providers and customers in Pakistan. The system facilitates easy booking for essential home maintenance services such as plumbing, electrical work, cleaning, and more.

## Key Features

- **User Roles**: Separate dashboards for Customers, Service Providers, and Administrators.
- **Service Management**: Categorized service listings including Household Maintenance, Home Improvement, and Tech Support.
- **Booking System**: Streamlined booking process with status tracking (Pending, Approved, Completed).
- **Feedback Loop**: Integrated rating and review system for transparency and quality control.
- **Admin Control**: Centralized panel for managing user approvals, system statistics, and reporting.
- **Responsive Design**: Fully optimized for various screen sizes using modern CSS.

## Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript (Vanilla).
- **Backend**: PHP 7.4 - 8.2+
- **Database**: MySQL.
- **UI Enhancements**: SweetAlert2 for interactive notifications and Botpress for AI support.

## Getting Started

### Prerequisites

- A local server environment such as XAMPP, WAMP, or MAMP.
- MySQL database server.

### Installation

1. Clone the repository or download the source files.
2. Place the project folder in your server's root directory (e.g., `htdocs` for XAMPP).
3. Open your database management tool (like phpMyAdmin) and create a new database named `home_care`.
4. Import the `sql/database.sql` file provided in this repository to set up the tables and initial data.
5. Update the database credentials in `includes/db_connect.php` if they differ from the default (root/no password).
6. Access the application via `http://localhost/Home_Service_Provider/index.php`.

## Directory Structure

- `/assets`: Contains CSS, JavaScript, and Image assets.
- `/auth`: Authentication pages for login and registration.
- `/dashboard`: User-specific control panels.
- `/includes`: Reusable PHP components like headers and database connectors.
- `/logic`: Backend processing scripts for forms and data operations.
- `/pages`: Main application pages (About, Contact, Services).
- `/services`: Detailed pages for individual service categories.
- `/sql`: Database schema and migration files.

## Project Maintenance

The code has been refactored for modularity and professional standards. Ensure that all new modules use the established `includes` pattern to maintain consistency across the platform.

## License

This project is open-source. Please check the local guidelines for usage and distribution.
