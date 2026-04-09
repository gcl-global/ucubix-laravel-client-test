# UCubix Laravel Client — Test Application

Interactive test application for the [ucubix/laravel-client](https://github.com/a2zwebltd/ucubix-laravel-client) package. Exercises all SDK functionality against the UCubix API through a single-page web UI.

## Purpose

- End-to-end testing of all API endpoints via the Laravel client facade
- Living documentation and reference integration example
- Rate limiting behavior testing (burst test with configurable RPM)
- Visual JSON response inspector with syntax highlighting

## Requirements

- PHP 8.2+
- Composer
- UCubix API key with whitelisted IP

## Setup

```bash
# Clone the repo
git clone <repo-url>
cd ucubix-laravel-client-test

# Install dependencies
composer install

# Configure environment
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set your API credentials:

```env
UCUBIX_API_KEY=your-api-key
UCUBIX_BASE_URL=https://ucubix.com/api/v1/
```

Publish the client config (optional):

```bash
php artisan vendor:publish --tag=ucubix-config
```

Start the server:

```bash
php artisan serve
```

Open [http://localhost:8000](http://localhost:8000).

## How It Works

The application is a single-page AJAX interface:

- **Left panel** — forms for every API endpoint, with input fields, hints, and parameter descriptions
- **Right panel** — JSON response viewer with syntax highlighting, response type info, and rate limit status
- **No page reloads** — all requests go through `/api/*` routes and return JSON

All API calls use the `Ucubix` facade from `ucubix/laravel-client`.

## Covered Endpoints

### Organisation
- `GET /api/organisation` — Organisation info, credit lines, balance summary

### Products
- `GET /api/products` — List with filters: `search`, `category`, `publisher`, `developer`, `franchise`, `platform`
- `GET /api/product` — Single product with regional pricing and metadata
- `GET /api/product-photos` — Product photos (paginated)
- `GET /api/product-screenshots` — Product screenshots (paginated)
- `GET /api/product-categories` — Product categories (paginated)
- `GET /api/product-publishers` — Product publishers (paginated)
- `GET /api/product-platforms` — Product platforms (paginated)
- `GET /api/product-franchises` — Product franchises (paginated)
- `GET /api/product-developers` — Product developers (paginated)

### Orders
- `GET /api/orders` — List with filters: `code`, `external_reference`
- `GET /api/order` — Single order detail
- `GET /api/order-items` — Order items (paginated)
- `POST /api/create-order` — Create order (product UUID, quantity, region, country)
- `POST /api/update-order` — Update order quantity
- `POST /api/cancel-order` — Cancel order

### License Keys
- `GET /api/license-key` — Single license key by UUID
- `POST /api/bulk-license-keys` — Bulk retrieve (up to 1000 UUIDs)

### Catalog Dictionaries
- `GET /api/categories` — All categories (paginated, sortable)
- `GET /api/publishers` — All publishers (paginated, sortable)
- `GET /api/platforms` — All platforms (paginated, sortable)
- `GET /api/developers` — All developers (paginated, sortable)
- `GET /api/franchises` — All franchises (paginated, sortable)

### Rate Limit Testing
- `POST /api/rate-limit/burst` — Burst test with configurable parameters:
  - `count` (1-200) — number of sequential API requests
  - `rpm` — override requests per minute (0 disables client throttling)
  - `max_retry` — override max 429 retry attempts

## Rate Limit Burst Test

The burst test fires real API requests within a single PHP process, showing how the client-side sliding window and server-side 429 handling behave:

```
POST /api/rate-limit/burst
{
    "count": 10,
    "rpm": 5,
    "max_retry": 2
}
```

Response includes:
- **config** — applied settings (RPM, window max, retry count)
- **summary** — total time, requests OK/throttled, whether 429 was hit, retry count
- **results** — per-request detail: elapsed time, throttle status, server remaining, window state
- **final_state** — server and client rate limit state after all requests

## Error Handling

All API errors are caught and returned as structured JSON:

| Error Type | HTTP Status | Source |
|---|---|---|
| `Authentication Error` | 401/403 | Invalid API key or IP not whitelisted |
| `Validation Error` | 422 | Invalid request parameters |
| `Rate Limit Exceeded` | 429 | All retries exhausted |
| `Invalid Arguments` | 400 | Invalid filter keys (client-side validation) |
| `API Error` | varies | All other API errors |

## Project Structure

```
app/
├── app/Http/Controllers/
│   └── UcubixController.php        # All endpoint handlers + burst test
├── routes/
│   ├── web.php                      # Single route: GET / (SPA page)
│   └── api.php                      # All API routes (no session middleware)
├── resources/views/ucubix/
│   └── index.blade.php              # SPA with AJAX forms + JSON viewer
├── config/ucubix.php                # Published client config
└── .env                             # API credentials
```

## License

MIT.
