# Rice Stock Management System - Setup & Usage Guide

## ✅ Completed Setup

Your Laravel Rice Stock Management application has been fully configured with:

### 1. **Authentication System** ✓
- User registration
- User login/logout
- Password reset functionality
- Protected routes (auth middleware applied)

### 2. **Dashboard** ✓
- Displays key metrics:
  - Total Rice Types
  - Total Quantity
  - Total Value (calculated from quantity × price)
- Quick access buttons to all features

### 3. **CRUD Operations (Rice Stock Management)** ✓
- **Create**: Add new rice stock entries
- **Read**: View list of all rice stocks
- **Update**: Edit existing rice stock information
- **Delete**: Remove rice stock entries
- All operations protected by authentication

### 4. **Reporting (Exports)** ✓
- **CSV Export**: Download rice stock data as CSV file
- **PDF Export**: Download rice stock data as PDF file (HTML format)
- Available from dashboard or rice list page

---

## 🚀 Getting Started

### 1. **Start the Development Server**
```bash
php artisan serve
```
Default: `http://localhost:8000`

### 2. **Register a New Account**
- Go to `http://localhost:8000/register`
- Enter email and password
- Click "Register"

### 3. **Login**
- Go to `http://localhost:8000/login`
- Use your registered credentials

### 4. **Access the Dashboard**
- After login, you'll see the Rice Stock Dashboard
- View total counts and values

---

## 📋 Application Routes

### Public Routes
- `/` - Welcome page
- `/register` - User registration
- `/login` - User login
- `/forgot-password` - Password reset

### Protected Routes (Requires Authentication)
- `/dashboard` - Main dashboard
- `/rice_stock` - List all rice stocks
- `/rice_stock/create` - Add new rice stock
- `/rice_stock/{id}` - View rice stock details
- `/rice_stock/{id}/edit` - Edit rice stock
- `/rice_stock/{id}` (DELETE) - Delete rice stock
- `/rice_stock/export/pdf` - Export as PDF
- `/rice_stock/export/csv` - Export as CSV
- `/profile` - User profile management

---

## 📝 File Structure Changes

### Controllers Updated
- **RiceStockController**: Complete CRUD + export functionality
  - `index()` - List all rice stocks
  - `create()` - Show create form
  - `store()` - Save new rice stock
  - `show()` - View details
  - `edit()` - Show edit form
  - `update()` - Update rice stock
  - `destroy()` - Delete rice stock
  - `exportPdf()` - Export as PDF
  - `exportCsv()` - Export as CSV

- **DashboardController**: Dashboard metrics (fixed field names)

### Views Created/Updated
- `resources/views/rice/index.blade.php` - List view
- `resources/views/rice/show.blade.php` - Details view
- `resources/views/rice/create.blade.php` - Create form
- `resources/views/rice/edit.blade.php` - Edit form
- `resources/views/dashboard.blade.php` - Dashboard with stats
- `resources/views/layouts/app.blade.php` - Main layout (supports @section syntax)

### Routes Updated
- `routes/web.php` - All CRUD and export routes wrapped in auth middleware

---

## 🔧 Database Schema

### Rice Stock Table
```
rice_stock (table name)
├── id (Primary Key)
├── rice_name (string)
├── quantity (integer)
├── price (decimal 8,2)
├── supplier (string, nullable)
├── created_at (timestamp)
└── updated_at (timestamp)
```

---

## 🔐 Authentication Features

✓ Register new users
✓ Login/Logout
✓ Email verification (optional)
✓ Password reset/forgot password
✓ Profile management
✓ Automatic session management

All CRUD operations require user to be logged in.

---

## 📊 Export Features

### CSV Export
- Downloads as: `rice-stock-report-YYYY-MM-DD.csv`
- Includes: #, Rice Name, Quantity, Price, Supplier
- Can be opened in Excel, Google Sheets, etc.

### PDF Export
- Downloads as: `rice-stock-report.pdf`
- Includes: Formatted table with all rice stock data
- Can be printed directly

---

## 🛠️ Troubleshooting

### Issue: "Not authenticated" error
**Solution**: Make sure you're logged in. Go to `/login` first.

### Issue: Database tables not created
**Solution**: Run migrations
```bash
php artisan migrate
```

### Issue: Cache issues
**Solution**: Clear application cache
```bash
php artisan cache:clear
php artisan view:clear
php artisan route:cache
```

### Issue: Views not rendering correctly
**Solution**: Make sure Vite is compiled
```bash
npm run build
```

---

## 📦 Technologies Used

- **Laravel 12** - PHP Framework
- **Laravel Breeze** - Authentication scaffolding
- **Tailwind CSS** - Styling
- **MySQL/SQLite** - Database
- **Blade** - Templating engine

---

## ✨ Key Features

✅ Complete authentication system
✅ Protected dashboard with metrics
✅ Full CRUD functionality for rice stock
✅ CSV export capability
✅ PDF export capability
✅ User-friendly interface
✅ Responsive design
✅ Error handling and validation
✅ Database timestamp tracking (created_at, updated_at)

---

## 🎯 Next Steps (Optional)

1. **Add Categories**: Implement rice types/categories
2. **Add Stock History**: Track price and quantity changes over time
3. **Add Search/Filter**: Filter rice by name, supplier, etc.
4. **Add Pagination**: Paginate the rice list for large datasets
5. **Add Permissions**: Different user roles (Admin, Manager, Viewer)
6. **Add Email Notifications**: Notify on low stock alerts
7. **Add Chart Visualization**: Display sales/stock trends with charts

---

## 📞 Support

For any issues or questions, refer to Laravel documentation:
- Laravel Docs: https://laravel.com/docs
- Laravel Breeze: https://laravel.com/docs/breeze

---

**Setup completed on:** May 15, 2026
**Version:** 1.0
