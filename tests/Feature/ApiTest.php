<?php

use App\Models\Author;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use function Pest\Laravel\deleteJson;
use function Pest\Laravel\getJson;
use function Pest\Laravel\postJson;
use function Pest\Laravel\putJson;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create([
        'password' => Hash::make('password123')
    ]);
});

it('can register a new user', function () {
    $response = postJson('/api/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'user' => [
                    'id',
                    'name',
                    'email',
                    'created_at',
                    'updated_at',
                ],
                'token'
            ]
        ])
        ->assertJson([
            'success' => true,
            'message' => 'User registered successfully',
            'data' => [
                'user' => [
                    'name' => 'Test User',
                    'email' => 'test@example.com',
                ]
            ]
        ]);
});

it('can login a user', function () {
    $response = postJson('/api/login', [
        'email' => $this->user->email,
        'password' => 'password123',
    ]);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'user' => [
                    'id',
                    'name',
                    'email',
                    'created_at',
                    'updated_at',
                ],
                'token'
            ]
        ])
        ->assertJson([
            'success' => true,
            'message' => 'Login successful',
            'data' => [
                'user' => [
                    'name' => $this->user->name,
                    'email' => $this->user->email,
                ]
            ]
        ]);
});

it('can get user profile', function () {
    Sanctum::actingAs($this->user);

    $response = getJson('/api/user');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'user' => [
                    'id',
                    'name',
                    'email',
                    'created_at',
                    'updated_at',
                ]
            ]
        ])
        ->assertJson([
            'success' => true,
            'data' => [
                'user' => [
                    'name' => $this->user->name,
                    'email' => $this->user->email,
                ]
            ]
        ]);
});

it('can logout a user', function () {
    Sanctum::actingAs($this->user);

    $response = postJson('/api/logout');

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'message' => 'Logged out successfully'
        ]);
});

// Authors tests
it('can list authors', function () {
    Sanctum::actingAs($this->user);
    Author::factory()->count(3)->create();

    $response = getJson('/api/authors');

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
        ])
        ->assertJsonCount(3, 'data');
});

it('can create an author', function () {
    Sanctum::actingAs($this->user);

    $response = postJson('/api/authors', [
        'name' => 'John Doe',
        'email' => 'john@example.com',
    ]);

    $response->assertStatus(201)
        ->assertJson([
            'success' => true,
            'message' => 'Author created successfully',
        ]);

    $this->assertDatabaseHas('authors', [
        'name' => 'John Doe',
        'email' => 'john@example.com',
    ]);
});

it('can get an author', function () {
    Sanctum::actingAs($this->user);
    $author = Author::factory()->create();

    $response = getJson("/api/authors/{$author->id}");

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'data' => [
                'id' => $author->id,
                'name' => $author->name,
                'email' => $author->email,
            ]
        ]);
});

it('can update an author', function () {
    Sanctum::actingAs($this->user);
    $author = Author::factory()->create();

    $response = putJson("/api/authors/{$author->id}", [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
    ]);

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'message' => 'Author updated successfully',
        ]);

    $this->assertDatabaseHas('authors', [
        'id' => $author->id,
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
    ]);
});

it('can delete an author', function () {
    Sanctum::actingAs($this->user);
    $author = Author::factory()->create();

    $response = deleteJson("/api/authors/{$author->id}");

    $response->assertStatus(204);

    $this->assertDatabaseMissing('authors', [
        'id' => $author->id,
    ]);
});

// Tags tests
it('can list tags', function () {
    Sanctum::actingAs($this->user);
    Tag::factory()->count(3)->create();

    $response = getJson('/api/tags');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'slug',
                    'created_at',
                    'updated_at',
                ]
            ]
        ])
        ->assertJsonCount(3, 'data');
});

it('can create a tag', function () {
    Sanctum::actingAs($this->user);

    $response = postJson('/api/tags', [
        'name' => 'Technology',
        'slug' => 'technology',
    ]);

    $response->assertStatus(201)
        ->assertJson([
            'success' => true,
            'message' => 'Tag created successfully',
        ]);

    $this->assertDatabaseHas('tags', [
        'name' => 'Technology',
        'slug' => 'technology',
    ]);
});

it('can get a tag', function () {
    Sanctum::actingAs($this->user);
    $tag = Tag::factory()->create();

    $response = getJson("/api/tags/{$tag->id}");

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'data' => [
                'id' => $tag->id,
                'name' => $tag->name,
                'slug' => $tag->slug,
            ]
        ]);
});

it('can update a tag', function () {
    Sanctum::actingAs($this->user);
    $tag = Tag::factory()->create();

    $response = putJson("/api/tags/{$tag->id}", [
        'name' => 'Science',
        'slug' => 'science',
    ]);

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'message' => 'Tag updated successfully',
        ]);

    $this->assertDatabaseHas('tags', [
        'id' => $tag->id,
        'name' => 'Science',
        'slug' => 'science',
    ]);
});

it('can delete a tag', function () {
    Sanctum::actingAs($this->user);
    $tag = Tag::factory()->create();

    $response = deleteJson("/api/tags/{$tag->id}");

    $response->assertStatus(204);

    $this->assertDatabaseMissing('tags', [
        'id' => $tag->id,
    ]);
});

// Posts tests
it('can list posts', function () {
    Sanctum::actingAs($this->user);
    Post::factory()->count(3)->create();

    $response = getJson('/api/posts');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                '*' => [
                    'id',
                    'author_id',
                    'title',
                    'content',
                    'status',
                    'published_at',
                    'created_at',
                    'updated_at',
                    'author' => [
                        'id',
                        'name',
                        'email',
                        'created_at',
                        'updated_at',
                    ],
                    'tags' => []
                ]
            ]
        ])
        ->assertJsonCount(3, 'data');
});

it('can create a post', function () {
    Sanctum::actingAs($this->user);
    $author = Author::factory()->create();
    $tag = Tag::factory()->create();

    $response = postJson('/api/posts', [
        'title' => 'Test Post',
        'content' => 'This is a test post content.',
        'status' => 'published',
        'published_at' => now()->toISOString(),
        'author' => [
            'id' => $author->id,
            'name' => $author->name,
            'email' => $author->email,
        ],
        'tags' => [
            [
                'name' => $tag->name,
                'slug' => $tag->slug,
            ]
        ]
    ]);

    $response->assertStatus(201)
        ->assertJson([
            'success' => true,
            'message' => 'Post created',
            'data' => [
                'title' => 'Test Post',
                'status' => 'published',
            ]
        ]);

    $this->assertDatabaseHas('posts', [
        'title' => 'Test Post',
        'status' => 'published',
    ]);
});

it('can get a post', function () {
    Sanctum::actingAs($this->user);
    $post = Post::factory()->create();

    $response = getJson("/api/posts/{$post->id}");

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'id',
                'title',
                'content',
                'status',
                'published_at',
                'author' => [
                    'id',
                    'name',
                    'email',
                ],
                'tags' => []
            ]
        ])
        ->assertJson([
            'success' => true,
            'data' => [
                'id' => $post->id,
                'title' => $post->title,
                'content' => $post->content,
                'status' => $post->status,
            ]
        ]);
});

it('can update a post', function () {
    Sanctum::actingAs($this->user);
    $post = Post::factory()->create();
    $author = Author::factory()->create();

    $response = putJson("/api/posts/{$post->id}", [
        'title' => 'Updated Post',
        'content' => 'This is updated content.',
        'status' => 'draft',
        'author_id' => $author->id,
    ]);

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'message' => 'Post updated successfully',
        ]);

    $this->assertDatabaseHas('posts', [
        'id' => $post->id,
        'title' => 'Updated Post',
        'content' => 'This is updated content.',
        'status' => 'draft',
        'author_id' => $author->id,
    ]);
});

it('can delete a post', function () {
    Sanctum::actingAs($this->user);
    $post = Post::factory()->create();

    $response = deleteJson("/api/posts/{$post->id}");

    $response->assertStatus(204);

    $this->assertDatabaseMissing('posts', [
        'id' => $post->id,
    ]);
});