# AI Copilot Instructions - Laundry Management System

## Project Overview
Laravel 9 + Vite SPA for managing laundry bookings, services, payments, and equipment with three user roles (Admin, Staff, Customer). Uses Blade templates, Tailwind CSS, Alpine.js frontend.

## Architecture

### Multi-Role System
The app enforces role-based access via the `User.role` field ('Admin', 'Staff', 'Customer'):
- **Role Middleware**: [app/Http/Middleware/](app/Http/Middleware/) (Admin.php, Staff.php, Customer.php) check `Auth::user()->role` and redirect to default dashboard
- **Route Protection**: Protect routes using `middleware(['auth', 'admin'])` or equivalent for roles
- **View Organization**: Templates in [resources/views/](resources/views/) organized by role (admin/, staff/, customer/)

### Core Data Models
**User** ([app/Models/User.php](app/Models/User.php)): `role` field determines access level
- **Booking** ([app/Models/Booking.php](app/Models/Booking.php)): Links customer, staff (optional), service; tracks status via `transaction_status` and datetime fields (`booking_date`, `booking_schedule`, `pickup_schedule`)
- **Service**: Available laundry services
- **Payment/Billing**: Transaction management
- **Equipment/EquipmentMonitoring**: Asset tracking

### Key Integration Points
- **Authentication**: Laravel Breeze + Sanctum (see [config/sanctum.php](config/sanctum.php))
- **Database**: MySQL/SQLite via Eloquent ([database/migrations/](database/migrations/))
- **Frontend**: Vite-bundled Blade templates with Tailwind/Alpine.js (entry point: [resources/js/app.js](resources/js/app.js), [resources/css/app.css](resources/css/app.css))

## Development Workflows

### Setup & Database
```bash
# Initial setup
composer install && npm install
php artisan key:generate
php artisan migrate:fresh --seed  # Create schema + sample data

# Reset database
php artisan migrate:fresh --seed
```

### Running Locally
- **Backend**: `php artisan serve` (starts at http://localhost:8000)
- **Frontend**: `npm run dev` (Vite dev server rebuilds CSS/JS on changes)
- **Production build**: `npm run build`

### Testing
- PHPUnit configured in [phpunit.xml](phpunit.xml)
- Run: `php artisan test` or `./vendor/bin/phpunit`
- Factories in [database/factories/](database/factories/) for seeding test data

## Patterns & Conventions

### Controllers
Controllers in [app/Http/Controllers/](app/Http/Controllers/) handle both routes:
- Pattern: `{Resource}Controller` (e.g., BookingController, PaymentController)
- Admin variants: `Admin{Resource}Controller` for admin-specific logic
- Use constructor injection for services/dependencies

### Routes
- **Web routes** ([routes/web.php](routes/web.php)): Form submissions, Blade rendering
- **API routes** ([routes/api.php](routes/api.php)): Sanctum-protected endpoints
- **Auth routes** ([routes/auth.php](routes/auth.php)): Login/register (auto-loaded by RouteServiceProvider)
- **Protected groups**: Wrap role-specific routes: `Route::middleware(['auth', 'admin'])->group(...)`

### Eloquent Models
- Use `protected $fillable` to specify mass-assignable fields
- Define relationships (belongsTo, hasMany) explicitly for clarity
- Cast datetime fields: `protected $casts = ['booking_date' => 'datetime']`
- Reference: [app/Models/Booking.php](app/Models/Booking.php) for relationships pattern

### Blade Templates
- Extend layout: `@extends('layouts.app')` 
- Role-based views in subdirectories: [resources/views/customer/](resources/views/customer/), [resources/views/admin/](resources/views/admin/), [resources/views/staff/](resources/views/staff/)
- Include components: `@include('components.booking-card')` or `<x-component-name />`

## Common Tasks

### Add a New Feature
1. Create migration: `php artisan make:migration create_table_name`
2. Create Model + Factory: `php artisan make:model ModelName -mf`
3. Add relationships in Model (see [app/Models/Booking.php](app/Models/Booking.php#L33-L42) example)
4. Create Controller: `php artisan make:controller FeatureController` (or AdminFeatureController)
5. Register routes in [routes/web.php](routes/web.php) with appropriate middleware
6. Create Blade template in [resources/views/](resources/views/) matching role

### Check Current Authentication
- `Auth::user()` returns authenticated User or null
- `Auth::user()->role` returns role string
- Use `@auth`, `@guest` Blade directives for conditional rendering

### Database Queries
- Use Eloquent via Models: `Booking::where('transaction_status', 'pending')->get()`
- Access relationships: `$booking->customer()->first()` or `$booking->customer` (eager load with `::with()`)
- Create: `Booking::create($validated)` (only fillable fields)

## File Structure Quick Reference
- **Business Logic**: [app/Http/Controllers/](app/Http/Controllers/)
- **Data Models**: [app/Models/](app/Models/)
- **Views**: [resources/views/](resources/views/) (organized by role)
- **Styling**: [resources/css/app.css](resources/css/app.css) (Tailwind)
- **Frontend JS**: [resources/js/app.js](resources/js/app.js) (Alpine.js, Axios)
- **Config**: [config/](config/) (app.php, auth.php, database.php, etc.)
- **Tests**: [tests/](tests/) (Feature/Unit)

## Important Notes
- Database timestamps auto-included in migrations (`$table->timestamps()`)
- Always load from `.env` for sensitive config, never hardcode
- Migrations are version-controlled; never edit old migrations—create new ones for schema changes
- Role-based redirects default to 'customer.dashboard' if unauthorized; ensure named routes exist
