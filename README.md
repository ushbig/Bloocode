# Digital Marketplace API

A scalable, production-grade Digital Marketplace API built with Laravel 12, Docker, PostgreSQL, and Redis. Creators can upload and sell digital products, while customers can purchase and securely download them.

## 🚀 Features

- **Authentication**: Laravel Sanctum with role-based access control (Creator/Customer)
- **Product Management**: Full CRUD for digital products with file uploads
- **Secure File Storage**: Files stored privately with temporary signed URLs for downloads
- **Purchase Flow**: Simulated payment processing with transaction tracking
- **RESTful API**: Clean, paginated endpoints with Laravel API Resources
- **Comprehensive Testing**: 19 feature tests covering all critical flows
- **Docker Support**: One-command setup with Docker Compose
- **Production Ready**: Queue support, proper error handling, and security best practices

## 📋 Tech Stack

- **Framework**: Laravel 12 (PHP 8.4)
- **Database**: PostgreSQL 15
- **Cache/Queue**: Redis
- **Authentication**: Laravel Sanctum
- **Web Server**: Nginx
- **Containerization**: Docker + Docker Compose

## 🛠️ Setup Instructions

### Prerequisites

- Docker & Docker Compose installed
- Git

### Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd techni
   ```

2. **Start Docker containers**
   ```bash
   docker-compose up -d
   ```

   This will start:
   - PHP-FPM (port: internal)
   - Nginx (port: 8888)
   - PostgreSQL (port: 5440)
   - Redis (port: 6390)

3. **Install dependencies** (if not already done)
   ```bash
   docker-compose exec app composer install
   ```

4. **Run migrations and seeders**
   ```bash
   docker-compose exec app php artisan migrate --seed
   ```

5. **Access the API**
   - Base URL: `http://localhost:8888/api/v1`

### Test Credentials

After running seeders, you can use these accounts:

**Creator Account:**
- Email: `creator@example.com`
- Password: `password123`

**Customer Account:**
- Email: `customer@example.com`
- Password: `password123`

## 📚 API Documentation

### Authentication Endpoints

#### Register
```http
POST /api/v1/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "role": "creator" // or "customer"
}
```

#### Login
```http
POST /api/v1/login
Content-Type: application/json

{
  "email": "creator@example.com",
  "password": "password123"
}
```

#### Logout
```http
POST /api/v1/logout
Authorization: Bearer {token}
```

### Product Endpoints

#### List Products (Public)
```http
GET /api/v1/products?sort_by=price&sort_order=asc
```

#### Create Product (Creator Only)
```http
POST /api/v1/products
Authorization: Bearer {token}
Content-Type: multipart/form-data

{
  "title": "Laravel Course",
  "description": "Complete Laravel guide",
  "price": 49.99,
  "status": "published",
  "file": <binary>
}
```

#### Update Product (Creator Only)
```http
PUT /api/v1/products/{id}
Authorization: Bearer {token}

{
  "title": "Updated Title",
  "price": 39.99
}
```

#### Delete Product (Creator Only)
```http
DELETE /api/v1/products/{id}
Authorization: Bearer {token}
```

### Purchase Endpoints (Customer Only)

#### Checkout Product
```http
POST /api/v1/products/{id}/checkout
Authorization: Bearer {token}

{
  "product_id": 1
}
```

#### View Library
```http
GET /api/v1/library
Authorization: Bearer {token}
```

#### Get Download Link
```http
GET /api/v1/products/{id}/download
Authorization: Bearer {token}
```

## 🧪 Running Tests

```bash
docker-compose exec app php artisan test
```

All 19 tests should pass, covering:
- Authentication (register, login, logout)
- Product CRUD operations
- Role-based access control
- Purchase flow
- Secure file downloads

## 🏗️ Architecture

### Action Pattern (Single Responsibility)

The application uses the **Action Pattern** exclusively for business logic and data access. Each action class has a single, well-defined responsibility.

#### Product Actions
- **GetProductsAction**: Retrieves filtered and sorted products
- **GetUserProductsAction**: Retrieves products for a specific user
- **CreateProductAction**: Creates a product with file upload
- **UpdateProductAction**: Updates a product and replaces files
- **DeleteProductAction**: Deletes a product and cleans up files

#### Purchase Actions
- **ProcessPurchaseAction**: Processes a purchase (with duplicate prevention)
- **GetUserPurchasesAction**: Retrieves user's purchase history

#### Download Actions
- **GenerateDownloadUrlAction**: Generates temporary signed download URLs
- **ServeProductFileAction**: Serves files after verification

### Benefits of Action Pattern

1. **Single Responsibility**: Each action does exactly one thing
2. **Testability**: Easy to test in isolation
3. **Reusability**: Actions can be called from multiple places
4. **Clarity**: Clear intent from class names
5. **Maintainability**: Changes isolated to specific actions

### Controller Layer (Thin Controllers)

Controllers are kept extremely thin and delegate everything to Actions:

```php
public function store(StoreProductRequest $request)
{
    $product = $this->createProductAction->execute(
        $request->user()->id,
        $request->validated(),
        $request->file('file')
    );
    
    return (new ProductResource($product))
        ->response()
        ->setStatusCode(201);
}
```

Controllers only:
- Validate input (via Form Requests)
- Call the appropriate Action
- Format responses (via API Resources)

### Dependency Injection

All Actions are injected via constructor:

```php
public function __construct(
    private GetProductsAction $getProductsAction,
    private CreateProductAction $createProductAction,
    private UpdateProductAction $updateProductAction,
    private DeleteProductAction $deleteProductAction
) {}
```

### SOLID Principles Applied

1. **Single Responsibility**: Each Action has one reason to change
   - `CreateProductAction`: Only creates products
   - `ProcessPurchaseAction`: Only processes purchases

2. **Open/Closed**: Actions can be extended without modification
   - New actions can be added without changing existing code

3. **Dependency Inversion**: Controllers depend on Actions (abstractions)
   - Easy to mock for testing
   - Clear dependencies

### Database Schema

```
users
├── id
├── name
├── email
├── password
├── role (creator/customer)
└── timestamps

products
├── id
├── user_id (FK)
├── title
├── description
├── price
├── status (draft/published)
├── deleted_at
└── timestamps

product_files
├── id
├── product_id (FK)
├── path
├── size
├── type
└── timestamps

purchases
├── id
├── user_id (FK)
├── product_id (FK)
├── amount
├── status (pending/completed)
└── timestamps
```

### Security Features

1. **File Access Control**: Files stored outside public directory
2. **Signed URLs**: Temporary download links with expiration
3. **Purchase Verification**: Downloads require valid purchase
4. **Role-Based Middleware**: Endpoint protection by user role
5. **Sanctum Tokens**: Secure API authentication

## 🚀 Deployment Guide

### Production Environment Setup

#### 1. Server Requirements
- Ubuntu 20.04+ or similar Linux distribution
- Docker & Docker Compose
- Domain name with SSL certificate

#### 2. Environment Configuration

Update `.env` for production:
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=marketplace_prod
DB_USERNAME=prod_user
DB_PASSWORD=<strong-password>

REDIS_HOST=redis
QUEUE_CONNECTION=redis
CACHE_STORE=redis
SESSION_DRIVER=redis
```

#### 3. Deployment Steps

```bash
# Pull latest code
git pull origin main

# Build containers
docker-compose -f docker-compose.prod.yml up -d --build

# Run migrations
docker-compose exec app php artisan migrate --force

# Cache configuration
docker-compose exec app php artisan config:cache
docker-compose exec app php artisan route:cache
docker-compose exec app php artisan view:cache

# Start queue worker
docker-compose exec app php artisan queue:work --daemon
```

#### 4. Queue Workers

For production, use Laravel Horizon or Supervisor to manage queue workers:

```bash
docker-compose exec app php artisan horizon
```

#### 5. File Storage

For production, configure S3 or similar object storage:

```env
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=your-key
AWS_SECRET_ACCESS_KEY=your-secret
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=your-bucket
```

#### 6. SSL/HTTPS

Use Let's Encrypt with Certbot or configure SSL in your load balancer.

#### 7. Monitoring

- Set up application monitoring (New Relic, Sentry)
- Configure log aggregation (ELK Stack, CloudWatch)
- Monitor queue performance with Horizon dashboard

### Cloud Platform Deployment

#### AWS
- Use ECS/Fargate for containers
- RDS for PostgreSQL
- ElastiCache for Redis
- S3 for file storage
- CloudFront for CDN

#### DigitalOcean
- App Platform or Droplets
- Managed PostgreSQL
- Managed Redis
- Spaces for file storage

#### Google Cloud Platform
- Cloud Run for containers
- Cloud SQL for PostgreSQL
- Memorystore for Redis
- Cloud Storage for files

## 📝 CI/CD Pipeline

### GitHub Actions Example

```yaml
name: CI/CD

on:
  push:
    branches: [ main ]
  pull_request:
    branches: [ main ]

jobs:
  test:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v2
      - name: Build containers
        run: docker-compose up -d
      - name: Run tests
        run: docker-compose exec -T app php artisan test
      
  deploy:
    needs: test
    if: github.ref == 'refs/heads/main'
    runs-on: ubuntu-latest
    steps:
      - name: Deploy to production
        run: |
          # Your deployment script here
```

## 🔧 Development

### Adding New Features

1. Create migration: `php artisan make:migration`
2. Create model: `php artisan make:model`
3. Create controller: `php artisan make:controller`
4. Create tests: `php artisan make:test`
5. Run tests: `php artisan test`

### Code Quality

```bash
# Run PHP CS Fixer
docker-compose exec app ./vendor/bin/pint

# Run PHPStan
docker-compose exec app ./vendor/bin/phpstan analyse
```

## 📄 License

This project is open-sourced software licensed under the MIT license.

## 👥 Contributors

Built as a technical assessment for Backend Engineer position.

## 📞 Support

For issues or questions, please open an issue in the repository.
