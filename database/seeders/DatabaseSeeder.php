<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Tag;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
        ]);
        $admin->forceFill(['is_admin' => true])->save();
 
        $users = User::factory(4)->create()->push($admin);
        $categories = Category::factory(5)->create();
        $tags = Tag::factory(10)->create();
 
        Post::factory(30)
            ->recycle($users)
            ->recycle($categories)
            ->create()
            ->each(function (Post $post) use ($users, $tags) {
                $post->tags()->attach($tags->random(rand(1, 3)));
 
                Comment::factory(rand(0, 4))
                    ->recycle($users)
                    ->for($post)
                    ->create();
            });
    }
}
