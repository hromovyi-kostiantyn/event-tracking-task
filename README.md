# Event Tracking Task

Minimal event tracking module with Laravel 12 backend and Nuxt 4 frontend.

## Requirements

- PHP 8.2+
- Composer
- Node.js 18+
- npm

## Backend Setup

```bash
cd backend

composer install

cp .env.example .env

php artisan migrate

php artisan serve
```

Backend runs on `http://localhost:8000`

## Frontend Setup

```bash
cd frontend

npm install

cp .env.example .env

npm run dev
```

Frontend runs on `http://localhost:3000`

## Configuration

### Auth Token

Set `AUTH_TOKEN` in `backend/.env`:

```env
AUTH_TOKEN=a3f8c2e1b9d4a7f6c8e2b5d1a9f4c7e3
```

Set the same token in `frontend/.env`:

```env
NUXT_PUBLIC_API_BASE=http://localhost:8000/api
NUXT_PUBLIC_ANALYTICS_TOKEN=a3f8c2e1b9d4a7f6c8e2b5d1a9f4c7e3
```

### Timezone

Statistics for "today" are calculated in **UTC**. All timestamps are stored as-is, but date filtering uses UTC.

## API Examples

### Get today's stats

```bash
curl -X GET http://localhost:8000/api/v1/stats/today \
  -H "Authorization: Bearer a3f8c2e1b9d4a7f6c8e2b5d1a9f4c7e3"
```

Response:

```json
{
  "date": "2026-01-18",
  "counts": {
    "page_view": 0,
    "cta_click": 0,
    "form_submit": 0
  },
  "total": 0
}
```

### Create event

```bash
curl -X POST http://localhost:8000/api/v1/events \
  -H "Authorization: Bearer a3f8c2e1b9d4a7f6c8e2b5d1a9f4c7e3" \
  -H "Content-Type: application/json" \
  -H "X-Idempotency-Key: 550e8400-e29b-41d4-a716-446655440000" \
  -d '{
    "type": "page_view",
    "ts": "2026-01-19T12:30:00Z",
    "session_id": "f47ac10b-58cc-4372-a567-0e02b2c3d479"
  }'
```

First request returns `201 Created`:
```json
{
  "data": {
    "id": 1,
    "type": "page_view",
    "ts": "2026-01-18T23:34:05.000000Z",
    "session_id": "f47ac10b-58cc-4372-a567-0e02b2c3d479"
  }
}
```

Repeating with same `X-Idempotency-Key` returns `200 OK` (duplicate ignored):
```json
{
  "data": {
    "id": 1,
    "type": "page_view",
    "ts": "2026-01-18T23:34:05.000000Z",
    "session_id": "f47ac10b-58cc-4372-a567-0e02b2c3d479"
  }
}
```

Using different `X-Idempotency-Key` returns new 200 OK record:
```json
{
  "data": {
    "id": 2,
    "type": "page_view",
    "ts": "2026-01-18T23:34:05.000000Z",
    "session_id": "f47ac10b-58cc-4372-a567-0e02b2c3d479"
  }
}
```

And finally, `stats/today` returns updated stats:
```json
{
  "date": "2026-01-18",
  "counts": {
    "page_view": 2,
    "cta_click": 0,
    "form_submit": 0
  },
  "total": 2
}
```