<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use Illuminate\Support\Str;
use App\Models\User;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first() ?? User::factory()->create([
            'name' => 'Seeder User',
            'email' => 'seeder@example.com',
            'password' => bcrypt('password'),
        ]);

        Post::create([
            'user_id' => $user->id,
            'title' => 'Seeder Post',
            'slug' => Str::slug('Seeder Post') . '-' . Str::random(5),
            'body' => 'This post was created manually from the seeder.',
        ]);
        // Raw SQL: INSERT INTO `posts` (...) VALUES (...);

        Post::factory()->count(3)->create(['user_id' => $user->id]);
        // Raw SQL: INSERT INTO `posts` SELECT ... FROM ...
    }
}
