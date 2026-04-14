# Rice Selling Business Management System

A complete Laravel-based web application for managing customers, rice menu items, orders, and payments for a rice-selling business.

## Features

### 1. Login Module ✅
- User authentication with email and password
- Login credentials validation
- Secure session handling
- Logout functionality
- Laravel authentication integration using Laravel Breeze

### 2. Rice Menu Management ✅
- Add new rice products
- View all rice items in a organized table
- Edit rice product details
- Delete rice items
- Store information includes:
  - Rice name (e.g., Jasmine, Brown, Dinorado)
  - Price per kilogram
  - Stock quantity
  - Description

### 3. Order Management ✅
- Create new orders
- Select rice item(s)
- Input quantity (in kilograms)
- Automatic computation of total cost (quantity × price)
- Display complete order details:
  - Rice name
  - Quantity
  - Price per kg
  - Total amount
- Save and view order records in database
- Track order status (pending/completed)

### 4. Payment Management ✅
- Process payment for orders
- Record payment transactions
- Update payment status (Paid / Unpaid)
- Display payment history
- Multiple payment methods (Cash, Card, Bank Transfer)
- Payment notes/remarks

## Project Structure

```
app/
  ├── Models/
  │   ├── Rice.php          # Rice product model
  │   ├── Order.php         # Order model
  │   ├── Payment.php       # Payment model
  │   └── User.php          # User model (with auth)
  └── Http/Controllers/
      ├── RiceController.php        # Rice CRUD operations
      ├── OrderController.php       # Order management
      └── PaymentController.php     # Payment processing

database/
  ├── migrations/
  │   ├── 2024_04_14_000001_create_rices_table.php
  │   ├── 2024_04_14_000002_create_orders_table.php
  │   └── 2024_04_14_000003_create_payments_table.php
  └── factories/
      └── UserFactory.php

resources/views/
  ├── dashboard.blade.php       # Main dashboard
  ├── rice/
  │   ├── index.blade.php       # List all rice products
  │   ├── create.blade.php      # Add new rice
  │   └── edit.blade.php        # Edit rice details
  ├── order/
  │   ├── index.blade.php       # List all orders
  │   ├── create.blade.php      # Create new order
  │   └── show.blade.php        # View order details
  └── payment/
      ├── index.blade.php       # Payment history
      ├── create.blade.php      # Process payment
      └── edit.blade.php        # Edit payment status

routes/
  └── web.php                  # Application routes
```

## Database Schema

### rices table
```sql
- id (Primary Key)
- name (string)
- description (text, nullable)
- price_per_kg (decimal 10,2)
- stock_quantity (integer)
- timestamps
```

### orders table
```sql
- id (Primary Key)
- user_id (Foreign Key → users)
- rice_id (Foreign Key → rices)
- quantity_kg (integer)
- price_per_kg (decimal 10,2)
- total_amount (decimal 10,2)
- status (string: pending, completed)
- timestamps
```

### payments table
```sql
- id (Primary Key)
- order_id (Foreign Key → orders)
- amount (decimal 10,2)
- status (string: paid, unpaid)
- payment_method (string: cash, card, bank_transfer)
- notes (text, nullable)
- timestamps
```

## Installation & Setup

### Prerequisites
- PHP 8.2 or higher
- Composer
- Laravel 12
- MySQL or SQLite database

### Installation Steps

1. **Clone/Navigate to project**
   ```bash
   cd c:\Users\Jakep\Desktop\laravel\nicolas_crud
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   npm run build
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Setup database**
   ```bash
   php artisan migrate
   ```

5. **Create test user (optional)**
   ```bash
   php artisan tinker
   > User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => bcrypt('password')])
   ```

6. **Run development server**
   ```bash
   php artisan serve
   ```

7. **Visit application**
   ```
   http://localhost:8000
   ```

## Usage Guide

### Login
1. Navigate to login page
2. Enter email and password
3. Click "Log In" button

### Managing Rice Products
1. Click **Rice** in navigation
2. Click **+ Add New Product** button
3. Fill in: Name, Description, Price per kg, Stock Quantity
4. Click **Add Product**
5. To edit: Click "Edit" button in rice table
6. To delete: Click "Delete" button (confirmation required)

### Creating Orders
1. Click **Orders** in navigation
2. Click **+ Create New Order** button
3. Select a rice product from dropdown
4. Enter quantity in kilograms
5. Total cost calculates automatically
6. Click **Create Order**
7. View all orders in orders list

### Processing Payments
1. In Orders list, click **Process** button for unpaid order
2. Verify the order total amount
3. Enter payment amount (must match order total)
4. Select payment method (Cash/Card/Bank Transfer)
5. (Optional) Add payment notes
6. Click **Process Payment**
7. View payment in **Payments** section

### Viewing Payment History
1. Click **Payments** in navigation
2. View all payment transactions
3. Edit payment status by clicking **Edit** button
4. Delete payment by clicking **Delete** button

## Models & Relationships

### User
```php
- hasMany(Order)
```

### Rice
```php
- hasMany(Order)
```

### Order
```php
- belongsTo(User)
- belongsTo(Rice)
- hasOne(Payment)
```

### Payment
```php
- belongsTo(Order)
```

## Key Features

- **Simple & Intuitive UI**: Easy-to-use interface for managing all operations
- **Real-time Stock Management**: Stock automatically decrements when order is created
- **Automatic Calculations**: Total amount calculated automatically based on quantity and price
- **Order Status Tracking**: Track orders as pending or completed
- **Payment Methods**: Support for multiple payment methods
- **Data Validation**: All forms validated on both client and server side
- **Responsive Design**: Works on desktop, tablet, and mobile devices (via Tailwind CSS)
- **Authentication**: Secure login system using Laravel Breeze
- **Database Relationships**: Proper model relationships for data integrity

## Technologies Used

- **Framework**: Laravel 12
- **Authentication**: Laravel Breeze
- **Database**: MySQL/SQLite with Laravel Migrations
- **Frontend**: Blade Templates with Tailwind CSS
- **Language**: PHP 8.2+
- **Package Manager**: Composer

## Notes

- All prices are displayed in Philippine Peso (₱)
- Stock is managed in kilograms (kg)
- Orders can only be created if sufficient stock is available
- Payment amount must exactly match order total
- Deleted payments will revert order status to pending
- All timestamps are automatically tracked (created_at, updated_at)

## Future Enhancements

- Customer management system
- Inventory alerts
- Sales reports and analytics
- Invoice generation
- Email notifications
- Multiple user roles (Admin, Cashier, Manager)
- Product categories
- Discount management

## Support

For issues or questions, refer to Laravel documentation:
- https://laravel.com/docs/12.x

---

**Version**: 1.0  
**Created**: April 14, 2026  
**Status**: Ready for Production
