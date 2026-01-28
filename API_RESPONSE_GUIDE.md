# API Response System Guide

All API responses now use the standardized response format defined in `config/responses.php`.

## Usage in Controllers

### 1. Add the Trait to Your Controller

```php
use App\Traits\ApiResponseTrait;

class YourController extends Controller
{
    use ApiResponseTrait;
}
```

### 2. Use Response Methods

#### Success Response (200)
```php
return $this->success($data, 'Optional custom message');
// Returns: code 20000, status 'ok', successful true
```

#### Created Response (201)
```php
return $this->created($data, 'Optional custom message');
// Returns: code 20100, status 'created', successful true
```

#### No Content Response (204)
```php
return $this->noContent('Optional message');
// Returns: code 20400, status 'no content', successful true
```

#### Bad Request Response (400)
```php
return $this->badRequest('Invalid request');
// Returns: code 40000, status 'bad request', successful false
```

#### Unauthorised Response (401)
```php
return $this->unauthorised('Authentication required');
// Returns: code 40100, status 'unauthorised', successful false
```

#### Invalid Credentials Response (401)
```php
return $this->invalidCredentials('Username or password is incorrect');
// Returns: code 40101, status 'invalid credentials', successful false
```

#### Forbidden Response (403)
```php
return $this->forbidden('You do not have permission');
// Returns: code 40300, status 'forbidden', successful false
```

#### Not Found Response (404)
```php
return $this->notFound('Resource not found');
// Returns: code 40400, status 'not found', successful false
```

#### Duplicate Response (409)
```php
return $this->duplicate('Resource already exists');
// Returns: code 40900, status 'duplicate', successful false
```

#### Unprocessable Entity Response (422)
```php
return $this->unprocessableEntity($errors, 'Validation failed');
// Returns: code 42200, status 'unprocessable entity', successful false
```

#### Server Error Response (500)
```php
return $this->serverError('Something went wrong');
// Returns: code 50000, status 'server error', successful false
```

## Response Format

All responses follow this structure:

```json
{
  "code": 20000,
  "status": "ok",
  "message": "Request was successful.",
  "successful": true,
  "data": {
    // Your data here
  }
}
```

## Error Handling

Validation errors are automatically handled by the global exception handler:

```php
// Automatic response for validation errors (422)
$request->validate([
    'email' => 'required|email|unique:users',
    'password' => 'required|min:8'
]);

// Returns:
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

## Custom Response

For custom responses not covered by the above methods:

```php
return $this->custom($code, $status, $message, $successful, $data, $httpCode);
```

Example:
```php
return $this->custom(
    code: 25000,
    status: 'partially_successful',
    message: 'Some items were processed',
    successful: true,
    data: $results,
    httpCode: 207
);
```

## Configuration

Modify response messages in `config/responses.php`:

```php
'success' => [
    'code' => 20000,
    'status' => 'ok',
    'successful' => true,
    'message' => 'Request was successful.',
],
```

## Benefits

✓ Consistent API response format
✓ Standardized error handling
✓ Easy to maintain response messages
✓ Automatic HTTP status code mapping
✓ Global exception handling
✓ Better API documentation
