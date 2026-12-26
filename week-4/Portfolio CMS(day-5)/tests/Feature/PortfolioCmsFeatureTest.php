<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioCmsFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('posts.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_user_can_register(): void
    {
        $response = $this->post(route('register.submit'), [
            'name' => 'Portfolio Tester',
            'email' => 'portfolio@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect(route('posts.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'portfolio@example.com',
        ]);
    }

    public function test_user_can_login(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.com',
            'password' => bcrypt('Password123!'),
        ]);

        $response = $this->post(route('login.submit'), [
            'email' => 'login@example.com',
            'password' => 'Password123!',
        ]);

        $response->assertRedirect(route('posts.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_authenticated_user_can_create_portfolio_project(): void
    {
        /** @var \App\Models\User $user */
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('posts.store'), [
            'title' => 'My Portfolio Project',
            'content' => 'A sample full-stack project.',
            'category' => 'Web Development',
            'live_url' => 'https://example.com',
            'github_url' => 'https://github.com/example/project',
            'status' => 'draft',
        ]);

        $response->assertRedirect(route('posts.index'));

        $this->assertDatabaseHas('posts', [
            'title' => 'My Portfolio Project',
            'user_id' => $user->id,
            'category' => 'Web Development',
            'status' => 'draft',
        ]);
    }

    public function test_authenticated_user_can_update_and_delete_project(): void
    {
        /** @var \App\Models\User $user */
        $user = User::factory()->create();

        $post = Post::create([
            'title' => 'Original Project',
            'content' => 'Original description',
            'category' => 'Other',
            'status' => 'draft',
            'user_id' => $user->id,
        ]);

        $updateResponse = $this->actingAs($user)->put(
            route('posts.update', $post),
            [
                'title' => 'Updated Project',
                'content' => 'Updated description',
                'category' => 'AI & Machine Learning',
                'live_url' => null,
                'github_url' => null,
                'status' => 'published',
            ]
        );

        $updateResponse->assertRedirect(route('posts.index'));

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Updated Project',
            'status' => 'published',
        ]);

        $deleteResponse = $this->delete(route('posts.destroy', $post));

        $deleteResponse->assertRedirect(route('posts.index'));

        $this->assertDatabaseMissing('posts', [
            'id' => $post->id,
        ]);
    }
}
