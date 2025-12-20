# Anagrammer Backend

This is the backend API for Anagrammer, a simple application that imports a wordbase and finds anagrams for a given word.
The backend is built with Laravel, uses MySQL for storage, and exposes a REST API consumed by a React frontend.

## Tech Stack
- PHP 8.2
- Laravel
- MySQL
- Docker & Docker Compose
- PHPUnit (unit testing)
- Swagger / OpenAPI (API documentation)

## Setup & Running

If there is a need to change the wordbase then that can be done at .env where theres 'WORDBASE_URL' that can be changed.

### Requirements
- Docker
- Docker Compose

### Start the backend
From the repository root:

### bash
docker compose up -d --build

## database
docker compose exec app php artisan migrate:fresh

## Tests
docker compose exec app php artisan test

## Swagger
- To generate Swagger documentation
docker compose exec app php artisan l5-swagger:generate

- Local
http://localhost:8000/api/documentation