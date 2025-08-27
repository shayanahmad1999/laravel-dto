# API Documentation

## Authentication

### Register
- **Endpoint**: `POST /api/register`
- **Description**: Register a new user
- **Request Body**:
  ```json
  {
    "name": "string",
    "email": "string",
    "password": "string",
    "password_confirmation": "string"
  }
  ```
- **Response**:
  ```json
  {
    "success": true,
    "message": "User registered successfully",
    "data": {
      "user": {
        "id": 1,
        "name": "string",
        "email": "string",
        "email_verified_at": "datetime",
        "created_at": "datetime",
        "updated_at": "datetime"
      },
      "token": "string"
    }
  }
  ```

### Login
- **Endpoint**: `POST /api/login`
- **Description**: Login a user
- **Request Body**:
  ```json
  {
    "email": "string",
    "password": "string"
  }
  ```
- **Response**:
  ```json
  {
    "success": true,
    "message": "Login successful",
    "data": {
      "user": {
        "id": 1,
        "name": "string",
        "email": "string",
        "email_verified_at": "datetime",
        "created_at": "datetime",
        "updated_at": "datetime"
      },
      "token": "string"
    }
  }
  ```

### Logout
- **Endpoint**: `POST /api/logout`
- **Description**: Logout a user (requires authentication)
- **Headers**: `Authorization: Bearer {token}`
- **Response**:
  ```json
  {
    "success": true,
    "message": "Logged out successfully"
  }
  ```

### User Profile
- **Endpoint**: `GET /api/user`
- **Description**: Get authenticated user profile (requires authentication)
- **Headers**: `Authorization: Bearer {token}`
- **Response**:
  ```json
  {
    "success": true,
    "message": "Success",
    "data": {
      "user": {
        "id": 1,
        "name": "string",
        "email": "string",
        "email_verified_at": "datetime",
        "created_at": "datetime",
        "updated_at": "datetime"
      }
    }
  }
  ```

## Authors

### List Authors
- **Endpoint**: `GET /api/authors`
- **Description**: Get all authors (requires authentication)
- **Headers**: `Authorization: Bearer {token}`
- **Response**:
  ```json
  {
    "success": true,
    "message": "Success",
    "data": [
      {
        "id": 1,
        "name": "string",
        "email": "string",
        "created_at": "datetime",
        "updated_at": "datetime"
      }
    ]
  }
  ```

### Create Author
- **Endpoint**: `POST /api/authors`
- **Description**: Create a new author (requires authentication)
- **Headers**: `Authorization: Bearer {token}`
- **Request Body**:
  ```json
  {
    "name": "string",
    "email": "string"
  }
  ```
- **Response**:
  ```json
  {
    "success": true,
    "message": "Author created successfully",
    "data": {
      "id": 1,
      "name": "string",
      "email": "string",
      "created_at": "datetime",
      "updated_at": "datetime"
    }
  }
  ```

### Get Author
- **Endpoint**: `GET /api/authors/{id}`
- **Description**: Get a specific author (requires authentication)
- **Headers**: `Authorization: Bearer {token}`
- **Response**:
  ```json
  {
    "success": true,
    "message": "Success",
    "data": {
      "id": 1,
      "name": "string",
      "email": "string",
      "created_at": "datetime",
      "updated_at": "datetime"
    }
  }
  ```

### Update Author
- **Endpoint**: `PUT /api/authors/{id}`
- **Description**: Update a specific author (requires authentication)
- **Headers**: `Authorization: Bearer {token}`
- **Request Body**:
  ```json
  {
    "name": "string",
    "email": "string"
  }
  ```
- **Response**:
  ```json
  {
    "success": true,
    "message": "Author updated successfully",
    "data": {
      "id": 1,
      "name": "string",
      "email": "string",
      "created_at": "datetime",
      "updated_at": "datetime"
    }
  }
  ```

### Delete Author
- **Endpoint**: `DELETE /api/authors/{id}`
- **Description**: Delete a specific author (requires authentication)
- **Headers**: `Authorization: Bearer {token}`
- **Response**:
  ```json
  {
    "success": true,
    "message": "Author deleted successfully"
  }
  ```

## Tags

### List Tags
- **Endpoint**: `GET /api/tags`
- **Description**: Get all tags (requires authentication)
- **Headers**: `Authorization: Bearer {token}`
- **Response**:
  ```json
  {
    "success": true,
    "message": "Success",
    "data": [
      {
        "id": 1,
        "name": "string",
        "slug": "string",
        "created_at": "datetime",
        "updated_at": "datetime"
      }
    ]
  }
  ```

### Create Tag
- **Endpoint**: `POST /api/tags`
- **Description**: Create a new tag (requires authentication)
- **Headers**: `Authorization: Bearer {token}`
- **Request Body**:
  ```json
  {
    "name": "string",
    "slug": "string"
  }
  ```
- **Response**:
  ```json
  {
    "success": true,
    "message": "Tag created successfully",
    "data": {
      "id": 1,
      "name": "string",
      "slug": "string",
      "created_at": "datetime",
      "updated_at": "datetime"
    }
  }
  ```

### Get Tag
- **Endpoint**: `GET /api/tags/{id}`
- **Description**: Get a specific tag (requires authentication)
- **Headers**: `Authorization: Bearer {token}`
- **Response**:
  ```json
  {
    "success": true,
    "message": "Success",
    "data": {
      "id": 1,
      "name": "string",
      "slug": "string",
      "created_at": "datetime",
      "updated_at": "datetime"
    }
  }
  ```

### Update Tag
- **Endpoint**: `PUT /api/tags/{id}`
- **Description**: Update a specific tag (requires authentication)
- **Headers**: `Authorization: Bearer {token}`
- **Request Body**:
  ```json
  {
    "name": "string",
    "slug": "string"
  }
  ```
- **Response**:
  ```json
  {
    "success": true,
    "message": "Tag updated successfully",
    "data": {
      "id": 1,
      "name": "string",
      "slug": "string",
      "created_at": "datetime",
      "updated_at": "datetime"
    }
  }
  ```

### Delete Tag
- **Endpoint**: `DELETE /api/tags/{id}`
- **Description**: Delete a specific tag (requires authentication)
- **Headers**: `Authorization: Bearer {token}`
- **Response**:
  ```json
  {
    "success": true,
    "message": "Tag deleted successfully"
  }
  ```

## Posts

### List Posts
- **Endpoint**: `GET /api/posts`
- **Description**: Get all posts (requires authentication)
- **Headers**: `Authorization: Bearer {token}`
- **Response**:
  ```json
  {
    "success": true,
    "message": "Success",
    "data": [
      {
        "id": 1,
        "author_id": 1,
        "title": "string",
        "content": "string",
        "status": "string",
        "published_at": "datetime",
        "created_at": "datetime",
        "updated_at": "datetime",
        "author": {
          "id": 1,
          "name": "string",
          "email": "string",
          "created_at": "datetime",
          "updated_at": "datetime"
        },
        "tags": [
          {
            "id": 1,
            "name": "string",
            "slug": "string",
            "created_at": "datetime",
            "updated_at": "datetime"
          }
        ]
      }
    ]
  }
  ```

### Create Post
- **Endpoint**: `POST /api/posts`
- **Description**: Create a new post (requires authentication)
- **Headers**: `Authorization: Bearer {token}`
- **Request Body**:
  ```json
  {
    "title": "string",
    "content": "string",
    "status": "string",
    "published_at": "datetime",
    "author": {
      "id": 1,
      "name": "string",
      "email": "string"
    },
    "tags": [
      {
        "name": "string",
        "slug": "string"
      }
    ]
  }
  ```
- **Response**:
  ```json
  {
    "success": true,
    "message": "Post created",
    "data": {
      "id": 1,
      "title": "string",
      "status": "string",
      "published_at": "datetime",
      "author": {
        "id": 1,
        "name": "string",
        "email": "string"
      },
      "tags": [
        {
          "id": 1,
          "name": "string",
          "slug": "string"
        }
      ]
    }
  }
  ```

### Get Post
- **Endpoint**: `GET /api/posts/{id}`
- **Description**: Get a specific post (requires authentication)
- **Headers**: `Authorization: Bearer {token}`
- **Response**:
  ```json
  {
    "success": true,
    "message": "Success",
    "data": {
      "id": 1,
      "title": "string",
      "content": "string",
      "status": "string",
      "published_at": "datetime",
      "author": {
        "id": 1,
        "name": "string",
        "email": "string"
      },
      "tags": [
        {
          "id": 1,
          "name": "string",
          "slug": "string"
        }
      ]
    }
  }
  ```

### Update Post
- **Endpoint**: `PUT /api/posts/{id}`
- **Description**: Update a specific post (requires authentication)
- **Headers**: `Authorization: Bearer {token}`
- **Request Body**:
  ```json
  {
    "title": "string",
    "content": "string",
    "status": "string",
    "published_at": "datetime",
    "author_id": 1
  }
  ```
- **Response**:
  ```json
  {
    "success": true,
    "message": "Post updated successfully",
    "data": {
      "id": 1,
      "author_id": 1,
      "title": "string",
      "content": "string",
      "status": "string",
      "published_at": "datetime",
      "created_at": "datetime",
      "updated_at": "datetime",
      "author": {
        "id": 1,
        "name": "string",
        "email": "string",
        "created_at": "datetime",
        "updated_at": "datetime"
      },
      "tags": [
        {
          "id": 1,
          "name": "string",
          "slug": "string",
          "created_at": "datetime",
          "updated_at": "datetime"
        }
      ]
    }
  }
  ```

### Delete Post
- **Endpoint**: `DELETE /api/posts/{id}`
- **Description**: Delete a specific post (requires authentication)
- **Headers**: `Authorization: Bearer {token}`
- **Response**:
  ```json
  {
    "success": true,
    "message": "Post deleted successfully"
  }
  ```

## Post Tags

### Attach Tag to Post
- **Endpoint**: `POST /api/posts/{post}/tags/attach`
- **Description**: Attach a tag to a post (requires authentication)
- **Headers**: `Authorization: Bearer {token}`
- **Request Body**:
  ```json
  {
    "tag_id": 1
  }
  ```
- **Response**:
  ```json
  {
    "success": true,
    "message": "Tag attached to post successfully",
    "data": {
      "id": 1,
      "author_id": 1,
      "title": "string",
      "content": "string",
      "status": "string",
      "published_at": "datetime",
      "created_at": "datetime",
      "updated_at": "datetime",
      "tags": [
        {
          "id": 1,
          "name": "string",
          "slug": "string",
          "created_at": "datetime",
          "updated_at": "datetime"
        }
      ]
    }
  }
  ```

### Detach Tag from Post
- **Endpoint**: `POST /api/posts/{post}/tags/detach`
- **Description**: Detach a tag from a post (requires authentication)
- **Headers**: `Authorization: Bearer {token}`
- **Request Body**:
  ```json
  {
    "tag_id": 1
  }
  ```
- **Response**:
  ```json
  {
    "success": true,
    "message": "Tag detached from post successfully",
    "data": {
      "id": 1,
      "author_id": 1,
      "title": "string",
      "content": "string",
      "status": "string",
      "published_at": "datetime",
      "created_at": "datetime",
      "updated_at": "datetime",
      "tags": []
    }
  }
  ```

### Sync Tags for Post
- **Endpoint**: `POST /api/posts/{post}/tags/sync`
- **Description**: Sync tags for a post (requires authentication)
- **Headers**: `Authorization: Bearer {token}`
- **Request Body**:
  ```json
  {
    "tag_ids": [1, 2, 3]
  }
  ```
- **Response**:
  ```json
  {
    "success": true,
    "message": "Tags synced successfully",
    "data": {
      "id": 1,
      "author_id": 1,
      "title": "string",
      "content": "string",
      "status": "string",
      "published_at": "datetime",
      "created_at": "datetime",
      "updated_at": "datetime",
      "tags": [
        {
          "id": 1,
          "name": "string",
          "slug": "string",
          "created_at": "datetime",
          "updated_at": "datetime"
        }
      ]
    }
  }