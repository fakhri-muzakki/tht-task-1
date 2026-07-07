<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

## Overview

REST API built with PHP and Laravel 12 for a simple online store.

### Features

- Product management (CRUD with Soft Delete)
- Create orders with one or more order items
- Inventory validation
- Race condition protection using database transactions and `lockForUpdate()`
- JSON responses
- Proper HTTP status codes

## Tech Stack

- PHP 8.3+
- Laravel 12
- PostgreSQL
- UUID primary keys

## Business Rules

1. An order must contain at least one order item.
2. Inventory can never become negative.
3. Flash sale race conditions are handled using database transactions and row locking.

## API Endpoints

### Create Product

`POST /api/products`

Request:

```json
{
    "name": "iPhone 16 Pro",
    "price": 19999000,
    "inventory": 10
}
```

Response:

```json
{
    "message": "Product created successfully.",
    "data": {
        "id": "019f3be8-4b79-7331-b7cd-2f2ef170f6ff",
        "name": "Laptop Kentang",
        "price": 19999000,
        "inventory": 10
    }
}
```

### Get Products

`GET /api/products`

Response:

```json
{
    "data": [
        {
            "id": "019f3bde-aa3a-7223-b18c-6ee64f71da1f",
            "name": "Laptop Asus",
            "price": 19999000,
            "inventory": 10
        }
    ]
}
```

### Get Product Detail

`GET /api/products/{id}`

Response:

```json
{
    "data": {
        "id": "019f3be8-4b79-7331-b7cd-2f2ef170f6ff",
        "name": "Laptop Kentang",
        "price": 19999000,
        "inventory": 10
    }
}
```

### Update Product

`PUT /api/products/{id}`

Request:

```json
{
    "name": "Laptop 3jt"
}
```

Response:

```json
{
    "message": "Product updated successfully.",
    "data": {
        "id": "019f3be8-4b79-7331-b7cd-2f2ef170f6ff",
        "name": "Laptop 3jt",
        "price": 19999000,
        "inventory": 10
    }
}
```

### Delete Product

`DELETE /api/products/{id}`

Response:

```json
{
    "message": "Product deleted successfully."
}
```

### Create Order

`POST /api/orders`

Request:

```json
{
    "customer_name": "Fakhri Muzakki",
    "items": [
        {
            "product_id": "PRODUCT_UUID",
            "quantity": 2
        }
    ]
}
```

Response: `201 Created`

Possible errors:

- `409 Conflict` - Insufficient inventory
- `422 Unprocessable Content` - Validation failed

### Get Order Detail

`GET /api/orders/{id}`

Response:

```json
{
    "data": {
        "id": "019f3bdf-d415-70e5-a356-2c555f5af93e",
        "customer_name": "Fakhri Muzakki",
        "items": [
            {
                "product_id": "019f3bde-aa3a-7223-b18c-6ee64f71da1f",
                "product_name": "Laptop Asus",
                "quantity": 2,
                "price": 19999000
            }
        ],
        "created_at": "2026-07-07T09:19:12.000000Z"
    }
}
```
