<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Day4FeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_loads_successfully(): void
    {
        $this->get('/')
            ->assertRedirect(route('posts.index'));
    }

    public function test_user_can_register(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Day Four Tester',
            'email' => 'day4-register@example.com',
            'password' => 'Password123!',
        ]);

        $response->assertCreated();

        $this->assertDatabaseHas('users', [
            'email' => 'day4-register@example.com',
        ]);
    }

    public function test_user_can_login(): void
    {
        User::create([
            'name' => 'Day Four Tester',
            'email' => 'day4-login@example.com',
            'password' => Hash::make('Password123!'),
        ]);

        $this->postJson('/api/login', [
            'email' => 'day4-login@example.com',
            'password' => 'Password123!',
        ])->assertOk()
          ->assertJsonStructure(['user', 'token']);
    }

    public function test_authenticated_user_can_create_post(): void
    {
        $user = User::create([
            'name' => 'Post Tester',
            'email' => 'day4-create@example.com',
            'password' => Hash::make('Password123!'),
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/posts', [
                'title' => 'Day 4 Test Post',
                'content' => 'Testing post creation.',
            ]);

        $response->assertCreated();

        $this->assertDatabaseHas('posts', [
            'title' => 'Day 4 Test Post',
            'user_id' => $user->id,
        ]);
    }

    public function test_authenticated_user_can_delete_post(): void
    {
        $user = User::create([
            'name' => 'Delete Tester',
            'email' => 'day4-delete@example.com',
            'password' => Hash::make('Password123!'),
        ]);

        $post = Post::create([
            'title' => 'Post to Delete',
            'content' => 'Testing post deletion.',
            'user_id' => $user->id,
        ]);

        $this->actingAs($user, 'sanctum')
            ->deleteJson("/api/posts/{$post->id}")
            ->assertOk();

        $this->assertDatabaseMissing('posts', [
            'id' => $post->id,
        ]);
    }
}
