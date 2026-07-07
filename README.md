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
- PHPUnit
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

## Testing

This project provides two types of testing:

- **Feature Tests** using PHPUnit to verify API functionality.
- **Flash Sale Race Condition Test** to demonstrate that the application safely handles concurrent orders without allowing negative inventory.

---

### Running Feature Tests

Run all feature tests using:

```bash
php artisan test
```

Or run a specific test class:

```bash
php artisan test --filter=ProductTest
```

```bash
php artisan test --filter=OrderTest
```

The feature tests cover:

- Product CRUD operations
- Order creation
- Order retrieval
- Inventory validation
- Proper HTTP status codes and JSON responses

---

### Flash Sale Race Condition Test

This project includes a custom Artisan command to simulate a flash sale scenario where multiple customers attempt to purchase the same product simultaneously.

#### Start the API Server

Before running the flash sale test, make sure the Laravel server is running.

```bash
php artisan serve
```

By default, the API will be available at:

```
http://127.0.0.1:8000
```

---

#### Run the Flash Sale Test

Open another terminal and execute:

```bash
php artisan flash-sale:test
```

The command will:

1. Remove previous test data.
2. Create a product with a configurable inventory.
3. Send multiple concurrent HTTP requests to the Order API.
4. Wait until all requests finish.
5. Display a summary of the results.

---

### Expected Result

For example:

- Concurrent Requests: **100**
- Product Inventory: **10**

Expected output:

| Metric              | Expected |
| ------------------- | -------: |
| Total Requests      |      100 |
| Successful Orders   |       10 |
| Failed Orders       |       90 |
| Remaining Inventory |        0 |
| Orders in Database  |       10 |

The command will finish with:

```
PASS - Race condition handled successfully.
```

This demonstrates that the application successfully prevents overselling and never allows the product inventory to become negative.

---

### Race Condition Protection

The Order API prevents race conditions by:

- Executing order creation inside a database transaction.
- Locking the selected product row using `lockForUpdate()`.
- Validating inventory after acquiring the database lock.
- Updating inventory atomically before creating the order item.

This ensures that even when many requests arrive simultaneously, only the available inventory can be purchased.
