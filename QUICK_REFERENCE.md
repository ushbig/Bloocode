# Quick Reference - Authenticated Routes

## Response Codes Reference

| Code | Status | Meaning | HTTP Status |
|------|--------|---------|------------|
| 20000 | ok | Success | 200 |
| 20100 | created | Resource created | 201 |
| 20400 | no content | Deleted successfully | 204 |
| 40000 | bad request | Bad request | 400 |
| 40100 | unauthorised | Not authenticated | 401 |
| 40101 | invalid credentials | Wrong login info | 401 |
| 40300 | forbidden | No permission | 403 |
| 40400 | not found | Resource not found | 404 |
| 40900 | duplicate | Already exists | 409 |
| 42200 | unprocessable entity | Validation failed | 422 |
| 50000 | server error | Server error | 500 |

## Middleware Protection

### Creator Middleware
```
Routes accessing: creator-only endpoints
Middleware alias: 'creator'
Error response: 40300 (Forbidden)
```

### Customer Middleware
```
Routes accessing: customer-only endpoints
Middleware alias: 'customer'
Error response: 40300 (Forbidden)
```

## All Authenticated Endpoints

### General (Any Auth)
- `POST /api/v1/logout` - Logout
- `GET  /api/v1/me` - Current user

### Creator Only
- `GET  /api/v1/my-products` - My products
- `POST /api/v1/products` - Create product
- `PUT  /api/v1/products/{id}` - Update product
- `DELETE /api/v1/products/{id}` - Delete product

### Customer Only
- `POST /api/v1/products/{id}/checkout` - Buy product
- `GET  /api/v1/library` - My purchases
- `GET  /api/v1/products/{id}/download` - Get download URL

### File Serving
- `GET  /download/{product}/{file}` - Download file

## Testing Authenticated Endpoints

### Generate a token
```php
$user = User::find(1);
$token = $user->createToken('app-token')->plainTextToken;
// Token: 1|actualTokenHere...
```

### Test with token
```bash
curl -H "Authorization: Bearer YOUR_TOKEN" http://localhost:8888/api/v1/me
```

### Expected Response Format
```json
{
  "code": 20000,
  "status": "ok",
  "message": "Request was successful.",
  "successful": true,
  "data": {
    "id": 1,
    "name": "John Creator",
    "email": "creator@example.com",
    "role": "creator"
  }
}
```

## Error Response Examples

### Forbidden (No Permission)
```json
{
  "code": 40300,
  "status": "forbidden",
  "message": "Creator access required.",
  "successful": false
}
```

### Validation Error
```json
{
  "code": 42200,
  "status": "unprocessable entity",
  "message": "Validation failed. Please check the errors.",
  "successful": false,
  "data": {
    "email": ["The email field is required."],
    "password": ["The password must be at least 8 characters."]
  }
}
```

### Not Found
```json
{
  "code": 40400,
  "status": "not found",
  "message": "Resource not found.",
  "successful": false
}
```

## Key Files Updated

| File | Changes |
|------|---------|
| `app/Services/ResponseService.php` | Created - Central response service |
| `app/Traits/ApiResponseTrait.php` | Created - Controller trait |
| `app/Http/Middleware/EnsureUserIsCreator.php` | Updated - Uses ResponseService |
| `app/Http/Middleware/EnsureUserIsCustomer.php` | Updated - Uses ResponseService |
| `app/Http/Controllers/Api/AuthController.php` | Updated - Uses trait methods |
| `app/Http/Controllers/Api/ProductController.php` | Updated - Uses trait methods |
| `app/Http/Controllers/Api/PurchaseController.php` | Updated - Uses trait methods |
| `app/Exceptions/Handler.php` | Created/Updated - Exception handling |

## Important Notes

✓ All authenticated routes require Bearer token in Authorization header
✓ Role-based access is enforced at middleware level
✓ Validation errors automatically return 422 with error details
✓ All responses follow `config/responses.php` format
✓ Exception handler catches all common errors
✓ Timestamps automatically included for created/updated fields
