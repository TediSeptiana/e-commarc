# e-comarch - E-Commerce Platform

A comprehensive e-commerce platform built with PHP and MySQL, featuring a robust database management system, administrative dashboard, and customer-facing interface.

## 🚀 Key Features

### Customer git

- **User Authentication**: Secure Login, Registration, and Forgot Password flows.
- **Product Catalog**: Browse products by category, view technical details, and search functionality.
- **Shopping Cart**: Real-time cart management with price calculations.
- **Order Management**: Track order history and status (Pending, Processing, Delivered, etc.).
- **Notifications**: System alerts for order updates and account activities.
- **User Profile**: Personal information management and profile image uploads.

### Administrative Features (Admin Dashboard)

- **Product Management**: Create, edit, and deactivate (soft delete) products with image support.
- **Order Tracking**: Comprehensive view and updates for all customer orders.
- **Inventory Control**: Real-time stock monitoring with threshold alerts.
- **Analytics**: Key performance indicators (Total Revenue, Sold Items, etc.).

## 🛠️ Technology Stack

- **Backend**: Native PHP
- **Database**: MySQL (Advanced schema with Triggers, Views, and Procedures)
- **Frontend**: HTML5, Vanilla CSS, JavaScript
- **Web Server**: Apache (XAMPP Recommended)

## 📁 Project Structure

```text
e-comarch/
├── admin/            # Administrative dashboard and logic
├── api/              # Backend API endpoints (JSON responses)
├── assets/           # CSS, JavaScript, and Image resources
├── database/         # SQL schema and consolidated scripts
├── index.php         # Customer landing page
└── ...               # Core application files
```

## 📊 Database Schema

The system uses a highly optimized MySQL schema (`ecommerce_db`) including:

- **Core Tables**: `users`, `products`, `orders`, `categories`, `roles`.
- **Advanced Features**:
  - **Inventory**: `product_variations`, `product_images`.
  - **Engagement**: `ratings`, `review_comments`.
  - **Performance**: `product_cache`, `product_search_index`.
  - **Audit & Security**: `audit_logs`, `backup_history`, `user_sessions`.
- **Logic**: Automated triggers for rating calculations and buyer statistics.

## 🔌 API Endpoints (`/api/`)

The platform provides a set of JSON endpoints for frontend-backend communication:

| Endpoint                  | Method | Description                         |
| ------------------------- | ------ | ----------------------------------- |
| `login.php`             | POST   | Authenticate user and start session |
| `register.php`          | POST   | Create new customer account         |
| `get_products.php`      | GET    | Fetch product list with filters     |
| `get_cart_details.php`  | GET    | Retrieve user's active cart         |
| `get_notifications.php` | GET    | List user system notifications      |
| `auth_middleware.php`   | -      | Session verification helper         |

## ⚙️ Installation & Setup

1. **Database Setup**:
   - Create a database named `ecommerce_db`.
   - Import `database/ecommerce_db.sql` into the newly created database.
2. **Configuration**:
   - Edit `api/config.php` to match your local database credentials (host, username, password).
3. **Run Application**:
   - Place the project in your web server's root (e.g., `htdocs` for XAMPP).
   - Navigate to `http://localhost/e-comarch` in your browser.
