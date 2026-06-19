# Multi-Vendor Ecommerce Marketplace

A comprehensive, feature-rich multi-vendor ecommerce marketplace built with Laravel 10. This platform enables multiple vendors to register, manage their products, process orders, and handle payments while providing customers with a seamless shopping experience.

## Key Features

### For Customers
- Browse products by categories, brands, and attributes
- Advanced product search and filtering
- Product comparison and wishlist
- Shopping cart with multi-vendor support
- Secure checkout with multiple payment gateways (Stripe, PayPal)
- Order tracking and history
- Product reviews and ratings
- Multiple shipping addresses
- Coupon and discount code support

### For Vendors
- Vendor registration and onboarding
- Product management (CRUD) with bulk import
- Inventory management with low stock alerts
- Order management and fulfillment
- Sales analytics and reports
- Store customization (logo, banner, description)
- Payout management and history
- Staff account management

### For Administrators
- Complete marketplace oversight
- Vendor approval workflow
- Commission management
- Category and brand management
- User and role management
- Permission-based access control
- CMS pages and blog management
- Banner and slider management
- SEO settings management
- System configuration
- Activity logging and audit trails
- Financial reports and analytics

## Technology Stack

| Technology | Version |
|------------|---------|
| PHP | ^8.1 |
| Laravel | ^10.10 |
| MySQL/MariaDB | 8.0+ |
| Composer | 2.x |
| Node.js | 18.x+ |
| NPM | 9.x+ |
| Intervention Image | ^2.7 |
| Laravel Passport | ^11.8 |
| Laravel Sanctum | ^3.3 |
| Laravel Socialite | ^5.5 |
| Stripe PHP SDK | ^7.0 |
| PayPal REST API | ^1.14 |
| Spatie Sitemap | ^7.0 |

## Architecture Overview

The application follows the MVC (Model-View-Controller) architectural pattern with Laravel's service container and facade system. Key architectural decisions include:

- **Repository Pattern**: Encapsulates data access logic (optional implementation)
- **Event-Driven Architecture**: Uses Laravel events and listeners for decoupled communication
- **Service Layer**: Business logic is encapsulated in service classes
- **Observer Pattern**: Model observers handle side effects and logging
- **Policy-Based Authorization**: Fine-grained access control with Laravel policies
- **API-First Design**: RESTful API endpoints for frontend and mobile apps
- **Queue-Based Processing**: Email notifications and heavy tasks are queued

## Folder Structure

```
├── app/
│   ├── Console/           # Artisan commands
│   ├── Events/            # Application events
│   ├── Exceptions/        # Custom exception handlers
│   ├── Helpers/           # Helper functions
│   ├── Http/
│   │   ├── Controllers/   # Controller classes
│   │   ├── Middleware/     # HTTP middleware
│   │   └── Requests/      # Form request validation
│   ├── Listeners/         # Event listeners
│   ├── Mail/              # Mailable classes
│   ├── Models/            # Eloquent models
│   ├── Observers/         # Model observers
│   ├── Providers/         # Service providers
│   ├── Services/          # Business logic services
│   └── Traits/            # Reusable traits
├── bootstrap/             # Framework bootstrapping
├── config/                # Configuration files
├── database/
│   ├── factories/         # Model factories
│   ├── migrations/        # Database migrations
│   └── seeders/           # Database seeders
├── public/                # Public assets
├── resources/
│   ├── css/               # CSS assets
│   ├── js/                # JavaScript assets
│   └── views/             # Blade templates
│       ├── admin/         # Admin panel views
│       ├── emails/        # Email templates
│       ├── errors/        # Error pages
│       ├── frontend/      # Customer-facing views
│       ├── layouts/       # Layout templates
│       └── vendor/        # Vendor panel views
├── routes/
│   ├── api.php            # API routes
│   ├── channels.php       # Broadcasting channels
│   ├── console.php        # Console commands
│   └── web.php            # Web routes
├── storage/               # Storage directory
├── tests/                 # Test files
└── vendor/                # Composer dependencies
```

## Installation Guide

### Prerequisites
- PHP 8.1 or higher
- Composer 2.x
- MySQL 8.0+ or MariaDB 10.3+
- Node.js 18.x+ and NPM 9.x+
- PHP Extensions: BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML, GD/Imagick

### Step 1: Clone the Repository

```bash
git clone <repository-url> marketplace
cd marketplace
```

### Step 2: Install Dependencies

```bash
composer install
npm install && npm run build
```

### Step 3: Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

Edit the `.env` file with your database credentials and other configuration:

```env
APP_NAME="Multi-Vendor Marketplace"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=marketplace
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=tls

STRIPE_KEY=pk_test_xxxxxxxx
STRIPE_SECRET=sk_test_xxxxxxxx

PAYPAL_CLIENT_ID=xxxxxxxx
PAYPAL_SECRET=xxxxxxxx
```

### Step 4: Database Setup

```bash
php artisan migrate
php artisan db:seed
```

### Step 5: Storage Link

```bash
php artisan storage:link
```

### Step 6: Start Development Server

```bash
php artisan serve
```

Visit `http://localhost:8000` to access the application.

## Default Credentials

| Role | Email | Password |
|------|-------|----------|
| Super Admin | admin@example.com | password |
| Vendor | vendor@example.com | password |
| Customer | customer@example.com | password |
| Manager | manager@example.com | password |
| Support Staff | support@example.com | password |

## User Roles & Permissions

### Super Admin
Full system access with all permissions. Can manage every aspect of the marketplace including system settings, users, roles, and permissions.

### Admin
Administrative access to manage the marketplace operations including vendors, products, orders, payments, and content management.

### Manager
Can manage products, orders, and vendors. Limited administrative capabilities without system configuration access.

### Vendor
Can manage own products, orders, inventory, store profile, and view sales reports. Cannot access other vendors' data.

### Vendor Staff
Limited access to vendor operations as assigned by the vendor. Can help manage products and orders.

### Support Staff
Can manage customer inquiries, support tickets, and contact messages. View-only access to orders and products.

### Inventory Staff
Can manage inventory levels, stock movements, and warehouse locations across all vendors.

### Finance Staff
Can manage payouts, commissions, financial reports, and transaction records.

### Customer
Regular customer account with shopping, order tracking, wishlist, and review capabilities.

## Module Descriptions

### User Management
Complete user lifecycle management with registration, authentication, profile management, and role-based access control.

### Vendor Management
Vendor registration, approval workflow, store profile management, staff accounts, and payout management.

### Product Management
Full product CRUD with support for simple, variable, and bundle product types. Includes inventory tracking, image galleries, attributes, and SEO metadata.

### Category & Brand Management
Hierarchical category tree with unlimited depth. Brand management with logo and website support.

### Order Management
Complete order lifecycle from placement to delivery. Supports status transitions, payment tracking, shipping management, and returns processing.

### Payment Processing
Integrated with Stripe and PayPal for secure payment processing. Supports multiple currencies and payment methods.

### Shipping Management
Multiple shipping methods with rate calculation. Supports flat rate, free shipping, local pickup, and express delivery options.

### Review System
Customer reviews with rating system, verification of purchases, and moderation workflow.

### Coupon System
Flexible coupon engine supporting percentage and fixed discounts, usage limits, minimum order requirements, and expiry dates.

### Content Management
CMS pages (About, Terms, Privacy, etc.), blog posts with categories and tags, and banner/slider management.

### SEO Management
Comprehensive SEO tools including meta tags, Open Graph, Twitter cards, sitemap generation, and structured data.

### Notification System
Multi-channel notifications (email, database) for orders, payments, vendor approvals, stock alerts, and reviews.

### Reports & Analytics
Sales reports, vendor performance analytics, product performance, customer insights, and financial summaries.

## API Documentation

The application provides a comprehensive RESTful API. Below is an overview of available endpoints:

### Authentication
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/auth/register` | Register new user |
| POST | `/api/auth/login` | Login user |
| POST | `/api/auth/logout` | Logout user |
| GET | `/api/auth/user` | Get authenticated user |
| PUT | `/api/auth/profile` | Update profile |

### Products
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/products` | List products |
| GET | `/api/products/{id}` | Get product details |
| POST | `/api/products` | Create product (vendor) |
| PUT | `/api/products/{id}` | Update product (vendor) |
| DELETE | `/api/products/{id}` | Delete product (vendor) |

### Categories
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/categories` | List categories |
| GET | `/api/categories/{id}` | Get category with products |

### Cart
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/cart` | Get cart items |
| POST | `/api/cart/add` | Add to cart |
| PUT | `/api/cart/{id}` | Update cart item |
| DELETE | `/api/cart/{id}` | Remove from cart |

### Orders
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/orders` | List user orders |
| POST | `/api/orders` | Place order |
| GET | `/api/orders/{id}` | Get order details |

### Checkout
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/checkout` | Process checkout |
| GET | `/api/shipping-methods` | Get shipping methods |

For full API documentation, see `/api/documentation` or import the Postman collection from `/docs/postman.json`.

## Admin Panel Guide

Access the admin panel at `/admin` with super admin or admin credentials.

### Dashboard
Overview of marketplace metrics including total sales, orders, vendors, products, and recent activities.

### User Management
- View, create, edit, and delete users
- Assign roles and permissions
- Manage user status and verification

### Vendor Management
- View all vendors and their status
- Approve or reject vendor applications
- Manage vendor commissions and payouts
- View vendor performance metrics

### Product Management
- View all products across vendors
- Moderate product listings
- Manage featured products
- Bulk product operations

### Order Management
- View and manage all orders
- Process order status updates
- Handle refunds and returns
- Generate invoices

### Content Management
- Create and edit CMS pages
- Manage blog posts and categories
- Configure banners and sliders
- SEO settings management

### System Settings
- Configure marketplace settings
- Manage payment gateways
- Configure shipping methods
- Tax rate management
- Email template customization

## Vendor Panel Guide

Access the vendor panel at `/vendor` with vendor account credentials.

### Dashboard
Overview of vendor-specific metrics: total sales, orders, products, revenue, and recent orders.

### Product Management
- Add new products with images, attributes, and variants
- Edit existing products
- Manage inventory and stock levels
- Bulk product import/export
- Product categories and tags

### Order Management
- View incoming orders
- Update order status (processing, shipped, delivered)
- Generate packing slips and shipping labels
- Handle returns and refunds

### Store Profile
- Customize store name, description, logo, and banner
- Update contact information
- Configure shipping settings
- Manage return policy

### Financial Management
- View sales reports and analytics
- Track earnings and commissions
- View payout history
- Manage bank account details

### Staff Management
- Invite staff members
- Assign roles and permissions
- Monitor staff activities

## Customer Account Guide

Customers can access their account at `/account` after logging in.

### Dashboard
View recent orders, wishlist items, and account summary.

### Order Management
- View all orders with status tracking
- Download invoices
- Request returns
- Cancel eligible orders

### Profile Management
- Update personal information
- Change password
- Manage shipping addresses
- Manage payment methods

### Wishlist & Compare
- Save products to wishlist
- Compare products side by side
- Move items to cart

### Reviews
- Write product reviews
- View review history
- Rate purchased products

## Security Features

- **CSRF Protection**: All forms include CSRF tokens
- **XSS Prevention**: Blade templating auto-escapes output
- **SQL Injection**: Eloquent ORM uses parameter binding
- **Authentication**: Laravel's built-in authentication with passport for API
- **Authorization**: Role-based access control with Laravel policies
- **Input Validation**: Form request validation for all inputs
- **Rate Limiting**: API rate limiting to prevent abuse
- **CORS**: Configurable Cross-Origin Resource Sharing
- **HTTPS**: Force HTTPS in production
- **Session Security**: Encrypted session data with HTTP-only cookies
- **File Upload Validation**: Strict file type and size validation
- **Password Hashing**: Bcrypt password hashing

## Performance Considerations

- **Caching**: Redis/Memcached for settings, categories, products, and currency rates
- **Database Indexing**: Proper indexes on frequently queried columns
- **Eager Loading**: Prevent N+1 queries with eager loading
- **Queue Workers**: Email notifications and heavy tasks should be queued
- **Image Optimization**: Automatic image resizing and caching
- **CDN**: Use CDN for static assets in production
- **Pagination**: All list endpoints are paginated
- **Minification**: CSS and JS assets are minified
- **OPcache**: Enable PHP OPcache in production

## Deployment Guide (Shared Hosting - Hostinger)

### Step 1: Prepare Files
1. Zip the project directory excluding `node_modules` and `.env`
2. Upload to your hosting via cPanel File Manager or FTP

### Step 2: Extract Files
Extract the uploaded zip to your document root (usually `public_html`).

### Step 3: Move Public Content
Move the contents of the `public` directory to your document root and update `index.php` paths:

```php
// public/index.php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
```

### Step 4: Configure Environment
1. Copy `.env.example` to `.env`
2. Update database credentials from cPanel MySQL Wizard
3. Set `APP_URL` to your domain

### Step 5: Set Permissions
```bash
chmod -R 775 storage bootstrap/cache
chmod -R 775 public/uploads
```

### Step 6: Database Setup
1. Create a MySQL database via cPanel
2. Import the database schema from `database/migrations`
3. Run the seeders remotely or use a local migration with remote DB import

### Step 7: Final Configuration
1. Set up cron job for scheduler: `* * * * * php /path/to/artisan schedule:run >> /dev/null 2>&1`
2. Configure queue worker: `php artisan queue:work --daemon`
3. Enable SSL via Let's Encrypt in cPanel

### Hostinger-Specific Tips
- Use PHP 8.1+ selector in cPanel
- Set document root to `public_html/public`
- Enable mod_rewrite for clean URLs
- Use MySQL remote access for local migration
- Configure email via Hostinger's email accounts

## Troubleshooting

### Common Issues

**White Screen / 500 Error**
```
Check storage/logs/laravel.log for details
Ensure file permissions are correct:
chmod -R 775 storage bootstrap/cache
```

**Database Connection Error**
```
Verify .env database credentials
Ensure MySQL service is running
Check database exists: CREATE DATABASE marketplace;
```

**Image Upload Issues**
```
Check storage link: php artisan storage:link
Verify upload directory permissions
Check PHP upload_max_filesize in php.ini
```

**Email Not Sending**
```
Verify MAIL_* settings in .env
Check mail driver configuration
Test with Mailtrap in development
```

**API Returns 401**
```
Ensure token is passed in Authorization header
Check token expiration
Verify user is active
```

### Debug Mode
Enable debug mode in `.env` for development:
```env
APP_DEBUG=true
APP_ENV=local
```

## Future Extension Possibilities

- **Multi-Warehouse Inventory**: Support for multiple warehouse locations
- **Dropshipping Module**: Automated order forwarding to suppliers
- **Subscription Products**: Recurring billing and subscription management
- **Mobile Apps**: Native iOS and Android applications
- **Multi-Language Support**: i18n for international markets
- **Advanced Analytics**: AI-powered sales predictions and recommendations
- **Marketplace Insurance**: Buyer and seller protection programs
- **Auction System**: Bidding and auction functionality
- **Digital Products**: Downloadable products with license management
- **Booking System**: Service-based bookings and appointments
- **Affiliate Marketing**: Commission-based affiliate program
- **POS Integration**: Point of sale integration for physical stores
- **Social Login**: Additional OAuth providers
- **Abandoned Cart Recovery**: Automated email reminders
- **Advanced Reporting**: Custom report builder and data export

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For support, please contact the development team or create an issue in the repository.

---

Built with [Laravel](https://laravel.com) | Version 1.0.0
