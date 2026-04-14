# QUICK START GUIDE

## Prerequisites
- PHP 8.2+
- Composer
- Node.js & NPM (for frontend build)
- MySQL or SQLite database

## Installation (5 minutes)

```bash
# Navigate to project
cd c:\Users\Jakep\Desktop\laravel\nicolas_crud

# Install PHP dependencies
composer install

# Install Node dependencies
npm install

# Generate application key
php artisan key:generate

# Run database migrations
php artisan migrate

# Build frontend assets
npm run build

# Start development server
php artisan serve
```

## First Time Setup

### 1. Access Application
Open browser: `http://localhost:8000`

### 2. Create Admin User
Option A - Via PHP Tinker:
```bash
php artisan tinker
> User::create(['name' => 'Admin', 'email' => 'admin@test.com', 'password' => bcrypt('password')])
```

Option B - Via Registration Page:
- Click "Register" on login page
- Fill in details
- Check email if verification required

### 3. Login
- Email: `admin@test.com`
- Password: `password`

## Main Navigation

After login, you'll see 4 main sections in the top menu:

1. **Dashboard** - Overview and quick actions
2. **Rice** - Manage rice products
3. **Orders** - Create and manage orders
4. **Payments** - Process and track payments

---

## Common Workflows

### Add a Rice Product
1. Click **Rice** in navigation
2. Click **+ Add New Product**
3. Fill form:
   - **Rice Name**: e.g., "Jasmine Rice"
   - **Description**: Details about the rice
   - **Price per kg**: ₱50.00
   - **Stock Quantity**: 100
4. Click **Add Product**

### Create an Order
1. Click **Orders** in navigation
2. Click **+ Create New Order**
3. **Select Rice Product**: Choose from dropdown
4. **Enter Quantity**: 5 kg
5. **Total calculates automatically**: ₱250.00
6. Click **Create Order**

### Process Payment
1. Click **Orders** in navigation
2. Find unpaid order
3. Click **Process** button
4. Verify amount (must match order total)
5. Select **Payment Method**: Cash/Card/Bank Transfer
6. (Optional) Add notes
7. Click **Process Payment**

### View Payment History
1. Click **Payments** in navigation
2. See all transactions with:
   - Payment ID
   - Order details
   - Amount
   - Status
   - Payment method
   - Date

---

## Useful Commands

```bash
# Create new database table
php artisan make:migration create_table_name

# Create model with migration
php artisan make:model ModelName -m

# Create controller with all CRUD methods
php artisan make:controller ControllerName -r

# Run specific migration
php artisan migrate

# Rollback migrations
php artisan migrate:rollback

# View all routes
php artisan route:list

# Access Laravel console
php artisan tinker

# Clear cache
php artisan cache:clear

# View logs
tail -f storage/logs/laravel.log

# Run tests
php artisan test
```

---

## Database Tips

### View Data in Database
```bash
php artisan tinker

# Check all rices
> Rice::all()

# Check all orders
> Order::all()

# Check all payments
> Payment::all()

# Create test data
> Rice::create(['name' => 'Basmati', 'price_per_kg' => 45, 'stock_quantity' => 200, 'description' => 'Premium Basmati'])
```

### Reset Database
```bash
# Delete all data and recreate
php artisan migrate:refresh

# Delete all data and recreate with seeders
php artisan migrate:refresh --seed
```

---

## Troubleshooting

### "SQLSTATE[HY000]: General error"
- Run: `php artisan migrate`

### Port 8000 Already in Use
```bash
php artisan serve --port=8001
```
Then visit: `http://localhost:8001`

### Blank White Page / 500 Error
1. Check error log: `storage/logs/laravel.log`
2. Run: `php artisan cache:clear`
3. Run: `php artisan config:clear`

### Route Not Found (404)
- Make sure routes are registered in `routes/web.php`
- Run: `php artisan route:list` to verify

### Asset Files Not Loading
```bash
npm run build
```

---

## File Locations

| What | Where |
|------|-------|
| Models | `app/Models/` |
| Controllers | `app/Http/Controllers/` |
| Views | `resources/views/` |
| Routes | `routes/web.php` |
| Migrations | `database/migrations/` |
| Configuration | `config/` |
| Database | `.env` (database settings) |

---

## Environment Variables

Edit `.env` file for:
```
APP_NAME=Laravel
APP_URL=http://localhost:8000
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

---

## Important Notes

⚠️ **Stock Management**:
- Stock automatically decreases when order is created
- Stock increases back if order is deleted
- Cannot order more than available stock

⚠️ **Payment Rules**:
- Payment amount MUST match order total exactly
- Payment status defaults to "Paid"
- Deleting payment reverts order to "Pending"

⚠️ **Authentication**:
- All modules require login
- Only authenticated users can access the system
- Logout clears session

---

## Support Resources

- **Laravel Docs**: https://laravel.com/docs/12.x
- **Laravel Breeze**: https://laravel.com/docs/12.x/starter-kits#breeze-and-blade
- **Eloquent ORM**: https://laravel.com/docs/12.x/eloquent
- **Blade Templates**: https://laravel.com/docs/12.x/blade

---

## Next Steps

1. ✅ Install and run the application
2. ✅ Create test user
3. ✅ Add some rice products
4. ✅ Create orders
5. ✅ Process payments
6. ✅ View reports

---

**Happy Managing! 🎉**

For detailed documentation, see `SYSTEM_DOCUMENTATION.md` and `IMPLEMENTATION_GUIDE.md`
