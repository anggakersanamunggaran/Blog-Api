# Blog API

A Laravel 12 REST API built with Onion Architecture, Redis Streams, and Clean Code principles.

---

## Tech Stack

- PHP 8.2
- Laravel 12
- MySQL 8
- Redis
- Nginx
- Docker

---

## Getting Started

### 1. Clone & enter project directory
```bash
cd blog-api
```

### 2. Copy environment file
```bash
cp .env.example .env
```

### 3. Update `.env`
```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=blog_db
DB_USERNAME=blog_user
DB_PASSWORD=secret

REDIS_CLIENT=phpredis
REDIS_HOST=redis
REDIS_PORT=6379
REDIS_PREFIX=
```

### 4. Build and start all containers
```bash
docker compose up -d --build
```

### 5. Enter the app container
```bash
docker exec -it blog_app bash
```

### 6. Install dependencies
```bash
composer install
```

### 7. Generate app key
```bash
php artisan key:generate
```

### 8. Run migrations
```bash
php artisan migrate
```

### 9. Seed a test user (optional)
```bash
php artisan tinker
\App\Models\User::create([
    'name'     => 'Test User',
    'email'    => 'test@test.com',
    'password' => bcrypt('password'),
]);
```

---

## Running the Application

### Start all containers
```bash
docker compose up -d
```

### Stop all containers
```bash
docker compose down
```

### Stop and remove volumes (reset database)
```bash
docker compose down -v
```

### Restart a specific container
```bash
docker compose restart app
docker compose restart nginx
docker compose restart mysql
docker compose restart redis
```

### View running containers
```bash
docker compose ps
```

### View logs
```bash
# All containers
docker compose logs

# Specific container
docker compose logs app
docker compose logs mysql

# Follow logs in real-time
docker compose logs -f app
```

---

## Running Workers (Redis Streams Consumer)

Workers must be run inside the app container:

```bash
docker exec -it blog_app bash
```

### Start notification worker
```bash
php artisan stream:post-published --group=notification-service
```

### Start payment worker
```bash
php artisan stream:post-published --group=payment-service
```

### Start multiple workers (scale out within same group)
```bash
# Terminal 1
php artisan stream:post-published --group=notification-service

# Terminal 2 — same group, different PID = different consumer
php artisan stream:post-published --group=notification-service
```

---

## API Endpoints

| Method | Endpoint | Description |
|---|---|---|
| `GET` | `/api/posts` | List all published posts |
| `POST` | `/api/posts` | Create a new post (status: draft) |
| `GET` | `/api/posts/{id}` | Get post detail |
| `PUT` | `/api/posts/{id}` | Update a post |
| `DELETE` | `/api/posts/{id}` | Delete a post |
| `POST` | `/api/posts/{id}/publish` | Publish a draft post |

### Example: Create a post
```bash
curl -X POST http://localhost:8000/api/posts \
  -H "Content-Type: application/json" \
  -d '{"title": "Hello World", "body": "Post content here"}'
```

### Example: Publish a post
```bash
curl -X POST http://localhost:8000/api/posts/1/publish
```

---

## Running Tests

```bash
# Enter container first
docker exec -it blog_app bash

# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Unit/PostServiceTest.php
php artisan test tests/Feature/PostApiTest.php

# Run with coverage
php artisan test --coverage
```

---

## Architecture Overview

```
app/
├── Domain/                          # Layer 1 — pure business rules
│   ├── Post/
│   │   ├── Models/Post.php
│   │   ├── Enums/PostStatus.php
│   │   ├── DTOs/PostData.php
│   │   └── Repositories/PostRepositoryInterface.php
│   ├── Comment/
│   │   ├── Models/Comment.php
│   │   ├── DTOs/CommentData.php
│   │   └── Repositories/CommentRepositoryInterface.php
│   └── Contracts/
│       └── StreamProducerInterface.php
├── Application/                     # Layer 2 — use cases / services
│   ├── Post/Services/PostService.php
│   └── Comment/Services/CommentService.php
├── Infrastructure/                  # Layer 3 — framework details
│   ├── Repositories/
│   │   ├── EloquentPostRepository.php
│   │   └── EloquentCommentRepository.php
│   └── Streams/
│       └── RedisStreamProducer.php
└── UI/                              # Layer 4 — HTTP layer
    └── Http/
        ├── Controllers/PostController.php
        ├── Requests/StorePostRequest.php
        └── Resources/PostResource.php
```

### Dependency Rule
```
UI → Infrastructure → Application → Domain
```
Outer layers depend on inner layers — never the reverse.

---

## Redis Stream Flow

```
POST /api/posts/{id}/publish
          ↓
PostService::publish()
          ↓
Redis Stream "posts" ← XADD event
          ↓                    ↓
notification-service      payment-service
(independent consumer)    (independent consumer)
          ↓                    ↓
   send email             process payment
```

---

## Useful Docker Commands

```bash
# Rebuild after Dockerfile changes
docker compose up -d --build

# Enter specific container
docker exec -it blog_app bash
docker exec -it blog_mysql bash
docker exec -it blog_redis redis-cli

# Check Redis stream
docker exec -it blog_redis redis-cli
XRANGE posts - +
XLEN posts

# Fix permission issues
docker exec -it blog_app bash
chmod -R 777 storage
chmod -R 777 bootstrap/cache
```# Blog-Api
