<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Blog;
use App\Models\User;

class BlogSeeder extends Seeder
{
    public function run()
    {
        // Ensure we have a user to assign posts to
        $user = User::first() ?? User::factory()->create();

        $blogs = [
            [
                'category' => 'Anime',
                'title' => 'Attack on Titan: The End of an Era',
                'content' => 'A deep dive into the legacy of Eren Yeager...',
                'image_url' => 'https://images.unsplash.com/photo-1557343133-b5cf261ace6b?auto=format&fit=crop&q=80&w=1170',
                'premium' => false,
            ],
            [
                'category' => 'Tech',
                'title' => 'The Future of AI in Coding',
                'content' => 'How AI tools are reshaping how we write code...',
                'image_url' => 'https://images.unsplash.com/photo-1677442136019-21780ecad995?auto=format&fit=crop&q=80&w=1332',
                'premium' => false,
            ],
            [
                'category' => 'Cars',
                'title' => 'Why the Nissan R34 Is a Legend',
                'content' => 'A tribute to the JDM masterpiece...',
                'image_url' => 'https://images.unsplash.com/photo-1611312752514-9439fdba223d?auto=format&fit=crop&q=80&w=1170',
                'premium' => true, // Example of premium content
            ],
        ];

        foreach ($blogs as $blog) {
            Blog::create(array_merge($blog, ['user_id' => $user->id]));
        }
    }
}