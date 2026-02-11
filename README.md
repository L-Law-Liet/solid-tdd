# Shopify Integration

Laravel 12 + PHP 8.4 integration with Shopify Admin API.

## Requirements

- PHP 8.4+
- Composer
- SQLite (default) or MySQL/PostgreSQL

## Installation

```bash
# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate
```

## Configuration

Add Shopify credentials to `.env`:

```env
SHOPIFY_SHOP_DOMAIN=your-store.myshopify.com
SHOPIFY_ACCESS_TOKEN=your-access-token
SHOPIFY_API_VERSION=2024-01
SHOPIFY_WEBHOOK_SECRET=your-webhook-secret
```

## Usage

### Sync Products

```bash
php artisan shopify:sync-products

# With custom limit
php artisan shopify:sync-products --limit=100
```

### Webhook Endpoint

```
POST /api/shopify/webhooks/{topic}/{action}
```

Supported topics:
- `products/create`
- `products/update`

## Testing

```bash
./vendor/bin/phpunit
```

## Project Structure

```
app/
├── Actions/Shopify/           # Single-purpose action classes
├── Contracts/Shopify/         # Interfaces
├── DTOs/Shopify/              # Data Transfer Objects
├── Http/Controllers/Api/      # API controllers
├── Models/                    # Eloquent models
├── Providers/                 # Service providers
├── Repositories/              # Data access layer
└── Services/Shopify/          # Service implementations
    └── Webhooks/              # Webhook handlers

tests/
├── Feature/Shopify/           # Feature tests
└── Unit/Shopify/              # Unit tests
```
