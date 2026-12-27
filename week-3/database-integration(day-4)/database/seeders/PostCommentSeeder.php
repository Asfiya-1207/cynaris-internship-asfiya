<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostCommentSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::factory(5)->create();

        $posts = Post::factory(20)->create([
            'user_id' => $users->random()->id,
        ]);

        foreach ($posts as $post) {
            Comment::factory(fake()->numberBetween(1, 3))->create([
                'post_id' => $post->id,
                'user_id' => $users->random()->id,
            ]);
        }
    }
}