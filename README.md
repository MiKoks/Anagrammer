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

## Architecture & Extensibility

The backend is made around small, replaceable components:

- WordFinder  
  Encapsulates the word similarity algorithm (currently anagram-based).  
  Can be replaced with another algorithm without changing controllers.

- WordbaseSource and WordbaseParser
  Define how the word list is loaded and parsed.  
  The current implementation streams a remote wordbase over HTTP for performance,
  but other sources can be added by binding different implementations.

- AnagramResponseFormatter  
  Controls the API response format independently of the finder logic.

Bindings are configured in AppServiceProvider, allowing algorithms,
parsers, and output formats to be swapped without touching application logic.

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