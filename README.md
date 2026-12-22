# Library Management System

A web-based Library Management System built with PHP and MySQL/MariaDB for managing book catalogs, member accounts, book requests, handovers, and borrowing/purchase records. Designed to run locally on XAMPP with a clean separation between public/member views, administrative panels, configuration files, and backend logic.

## Features

### Member / User Portal
- **Account Lifecycle:** Register new accounts (`register.php`), sign in (`login.php`), sign out (`logout.php`), and manage profile details (`profile.php`).
- **Book Discovery:** Browse and search available titles across the catalog (`catalog.php`).
- **Book Requests:** Submit requests for books (`request_book.php`).
- **Transaction & Borrowing History:** Review personal borrowing/purchase records (`purchase_history.php`).

### Administrator Portal
- **Dashboard Overview:** Monitor system activity and library summaries (`admin_dashboard.php`).
- **Book Inventory CRUD:** Create, read, update, and delete book records (`admin_books.php`, `create.php`, `update.php`, `delete.php`).
- **Handover Processing:** Track and complete book handovers (`handover.php`).
- **User Administration:** Inspect and manage registered member accounts (`admin_users.php`).

## Project Structure

```text
library-management-system/
├── config/                 # Database connection and environment settings
├── css/                    # Stylesheets and layout rules
├── images/                 # Book covers, icons, and UI images
├── logic/                  # Backend handlers, validation, and business logic
├── sql/                    # Database schema and seed scripts (kept local by .gitignore)
├── admin_books.php         # Admin book catalog management
├── admin_dashboard.php     # Admin overview dashboard
├── admin_navbar.php        # Admin navigation component
├── admin_users.php         # Admin user management
├── catalog.php             # Member/public book catalog
├── create.php              # Add new book record
├── delete.php              # Delete book record
├── footer.php              # Shared page footer
├── handover.php            # Book handover workflow
├── index.php               # Application entry point
├── login.php               # User sign-in page
├── logout.php              # Session logout handler
├── navbar_user.php         # Member navigation component
├── profile.php             # Member profile page
├── purchase_history.php    # Member borrowing/purchase history
├── register.php            # Member registration page
├── request_book.php        # Book request form/handler
├── update.php              # Update existing book record
├── .gitignore              # Ignored local artifacts, secrets, and dumps
└── README.md               # Project documentation
