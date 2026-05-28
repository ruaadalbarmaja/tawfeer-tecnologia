# Project Structure

## Directory Organization

```
tawfeer-tecnologia-website/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/           # Admin panel controllers
│   │   │   │   ├── CategoryController.php
│   │   │   │   ├── CompanyInfoController.php
│   │   │   │   ├── ContactMessageController.php
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── NotificationController.php
│   │   │   │   ├── PartnerController.php
│   │   │   │   ├── ProfileController.php
│   │   │   │   ├── ProjectController.php
│   │   │   │   ├── ServiceController.php
│   │   │   │   ├── StatisticController.php
│   │   │   │   └── TestimonialController.php
│   │   │   ├── Auth/            # Authentication controllers
│   │   │   │   └── LoginController.php
│   │   │   ├── Website/         # Public website controllers
│   │   │   │   ├── ContactController.php
│   │   │   │   └── HomeController.php
│   │   │   └── Controller.php   # Base controller
│   │   ├── Middleware/          # Application middleware
│   │   │   └── RedirectIfAuthenticated.php
│   │   └── Requests/            # Form request validation
│   │       ├── CategoryRequest.php
│   │       ├── CompanyInfoRequest.php
│   │       ├── ContactMessageRequest.php
│   │       ├── PartnerRequest.php
│   │       ├── ProfileRequest.php
│   │       ├── ProjectRequest.php
│   │       ├── ServiceRequest.php
│   │       ├── StatisticRequest.php
│   │       ├── TestimonialRequest.php
│   │       └── WebsiteContactRequest.php
│   ├── Models/                  # Eloquent models
│   │   ├── Category.php
│   │   ├── CompanyInfo.php
│   │   ├── ContactMessage.php
│   │   ├── Partner.php
│   │   ├── Project.php
│   │   ├── Representative.php
│   │   ├── Service.php
│   │   ├── Statistic.php
│   │   ├── Testimonial.php
│   │   └── User.php
│   └── Providers/               # Service providers
│       └── AppServiceProvider.php
├── bootstrap/                   # Application bootstrap
├── config/                      # Configuration files
├── database/
│   ├── factories/              # Model factories
│   ├── migrations/             # Database migrations
│   └── seeders/                # Database seeders
├── public/                      # Web root
│   ├── admin/                  # Admin panel assets
│   ├── storage/                # Storage symlink
│   └── website/                # Public website assets
├── resources/
│   ├── css/                    # CSS files
│   │   └── app.css
│   ├── js/                     # JavaScript files
│   │   ├── bootstrap.js
│   │   └── website.js
│   └── views/                  # Blade templates
│       ├── auth/               # Authentication views
│       ├── layouts/            # Layout templates
│       └── pages/              # Page templates
├── routes/                      # Route definitions
│   ├── console.php             # Artisan commands
│   └── web.php                 # Web routes
├── storage/                     # Storage directory
├── tests/                       # Test files
│   ├── Feature/                # Feature tests
│   ├── Unit/                   # Unit tests
│   ├── Pest.php                # Pest bootstrap
│   └── TestCase.php            # Test base class
└── vendor/                      # Composer dependencies
```

## Key Architectural Patterns

### MVC Structure
- **Models**: Represent database entities with Eloquent ORM
- **Controllers**: Handle HTTP requests and business logic
- **Views**: Blade templates for presentation layer

### Separation of Concerns
- **Admin vs Website**: Clear separation between admin panel and public website
- **Controller Organization**: Controllers grouped by domain (Admin, Website, Auth)
- **Request Validation**: Dedicated request classes for form validation

### Data Models
The application manages several core entities:
- **Services**: Company services with titles, descriptions, and icons
- **Projects**: Company projects/portfolio items
- **Categories**: Project/service categories
- **Testimonials**: Client testimonials
- **Partners**: Company partners
- **Statistics**: Company statistics/metrics
- **Contact Messages**: Messages from website visitors
- **Company Info**: General company information

### Route Organization
- **Public Routes**: `/`, `/contact` (POST)
- **Auth Routes**: `/login`, `/logout`
- **Admin Routes**: `/admin/*` (protected by auth middleware)
- **Resource Routes**: Standard CRUD routes for admin entities

### Asset Organization
- **Public Assets**: Organized by section (admin/, website/)
- **Source Assets**: CSS/JS in resources directory
- **Compiled Assets**: Likely processed through build system

## Naming Conventions
- **Controllers**: `{Entity}Controller.php` (e.g., `ServiceController.php`)
- **Models**: Singular PascalCase (e.g., `Service.php`)
- **Views**: kebab-case with `.blade.php` extension
- **Routes**: Named routes with `admin.` prefix for admin routes
- **Database Tables**: Plural snake_case (Laravel convention)