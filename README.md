# Task Manager API (Symfony 6.4)

A clean, production-style REST API built with Symfony for managing Projects and Tasks.

This project follows a layered architecture (DTO + Service + Repository pattern) and is fully containerized using Docker.

## Tech Stack

- PHP 8.3
- Symfony 6.4 (LTS)
- Doctrine ORM
- MySQL 8
- Docker / Docker Compose
- Symfony Validator
- KNP Paginator
- REST API (JSON only)

## Architecture

This project is structured using a clean layered approach:

`Controller → DTO → Service → Repository → Entity → DB`

Key principles:

- Separation of concerns
- SOLID principles
- DRY (`BaseRepository`)
- Stateless API design
- Strict validation layer (DTO)

## Features

### Projects

- Create project
- List all projects
- Get single project
- Delete project

### Tasks

- Create task
- Update task
- Delete task
- Get single task
- List tasks (sorted by priority)
- Assign task to project (nullable relation)

### System Features

- DTO-based request handling
- Service layer for business logic
- BaseRepository abstraction (DRY)
- Standardized API response format
- Pagination support (KNP Paginator)
- Symfony Validator integration
- Fully stateless JSON API

## Run with Docker

### 1. Build containers

```bash
docker compose up -d --build
```

### 2. Install dependencies

```bash
docker compose exec app composer install
```

### 3. Create database

```bash
docker compose exec app php bin/console doctrine:database:create
```

### 4. Run migrations

```bash
docker compose exec app php bin/console doctrine:migrations:migrate
```

### 5. Access application

API is available at:

`http://localhost:8080`

## API Endpoints

### Projects

**Create Project**

`POST /api/projects`

Body:

```json
{
  "name": "My Project"
}
```

**Get All Projects**

`GET /api/projects?page=1`

**Get Single Project**

`GET /api/projects/{id}`

**Delete Project**

`DELETE /api/projects/{id}`

### Tasks

**Create Task**

`POST /api/tasks`

Body:

```json
{
  "name": "Fix bug",
  "priority": 1,
  "project_id": 1
}
```

**Get All Tasks (sorted by priority)**

`GET /api/tasks?page=1`

**Get Single Task**

`GET /api/tasks/{id}`

**Update Task**

`PUT /api/tasks/{id}`

**Delete Task**

`DELETE /api/tasks/{id}`

## API Response Format

All responses follow a unified structure:

```json
{
  "success": true,
  "message": "Operation successful",
  "data": {},
  "errors": null
}
```

## Pagination

List endpoints support pagination:

`GET /api/tasks?page=1&limit=10`

Response:

```json
{
  "data": [],
  "meta": {
    "page": 1,
    "per_page": 10,
    "total": 50
  }
}
```

## Validation

All input is validated using Symfony Validator via DTOs:

- Required fields enforced
- Type safety ensured
- Clean error responses

## Design Decisions

- No frontend (API-only architecture)
- No session / CSRF (stateless API)
- DTOs instead of direct Request handling
- Services isolate business logic
- Repository layer abstracts DB logic
- Clean separation for scalability

## Possible Improvements

- JWT authentication (`LexikJWTAuthenticationBundle`)
- API rate limiting
- Swagger / OpenAPI documentation
- Event-driven architecture (Symfony Messenger)
- Unit + functional tests
- Cache layer (Redis)
