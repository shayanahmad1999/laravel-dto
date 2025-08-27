# Laravel DTO Project

This is a Laravel project demonstrating the use of Data Transfer Objects (DTOs) for handling data between layers in a clean architecture approach.

## Project Overview

The project implements a simple blog system with the following entities:
- **Authors**: Writers who create posts
- **Posts**: Blog posts written by authors
- **Tags**: Categories that can be assigned to posts

The project uses DTOs to transfer data between different layers of the application, ensuring type safety and clear data contracts.

## Key Features

- **Data Transfer Objects (DTOs)**: Clean data structures for transferring data between layers
- **Repository Pattern**: Separation of data access logic
- **Service Layer**: Business logic encapsulation
- **API Endpoints**: RESTful API for managing authors, posts, and tags
- **Request Validation**: Form request validation for incoming data

## Project Structure

```
app/
├── DTOs/           # Data Transfer Objects
├── Http/
│   ├── Controllers/ # API Controllers
│   └── Requests/   # Form Request Validation
├── Models/         # Eloquent Models
├── Repositories/   # Data Access Layer
└── Services/       # Business Logic Layer
```

## Installation

1. Clone the repository:
   ```bash
   git clone <repository-url>
   ```

2. Install PHP dependencies:
   ```bash
   composer install
   ```

3. Install Node dependencies:
   ```bash
   npm install
   ```

4. Copy and configure the environment file:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. Configure your database in the `.env` file and run migrations:
   ```bash
   php artisan migrate
   ```

6. Start the development server:
   ```bash
   php artisan serve
   ```

## API Endpoints

- `GET /api/authors` - List all authors
- `POST /api/authors` - Create a new author
- `GET /api/authors/{id}` - Get a specific author
- `PUT /api/authors/{id}` - Update an author
- `DELETE /api/authors/{id}` - Delete an author

- `GET /api/posts` - List all posts
- `POST /api/posts` - Create a new post
- `GET /api/posts/{id}` - Get a specific post
- `PUT /api/posts/{id}` - Update a post
- `DELETE /api/posts/{id}` - Delete a post

- `GET /api/tags` - List all tags
- `POST /api/tags` - Create a new tag
- `GET /api/tags/{id}` - Get a specific tag
- `PUT /api/tags/{id}` - Update a tag
- `DELETE /api/tags/{id}` - Delete a tag

## DTO Usage

DTOs are used to ensure consistent data structures throughout the application:

```php
// Creating an Author DTO
$authorData = new AuthorData([
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'bio' => 'Software Developer'
]);

// Using in a service
$author = $this->authorService->create($authorData);
```

## Testing

Run the test suite:
```bash
php artisan test
```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## License

This project is open-sourced software licensed under the MIT license.
