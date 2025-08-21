<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run()
    {
        $posts = [
            [
                'title' => 'Getting Started with Laravel',
                'description' => 'Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects.',
                'image' => 'laravel-post.jpg'
            ],
            [
                'title' => 'Building Beautiful UIs with Bootstrap',
                'description' => 'Bootstrap is a free and open-source CSS framework directed at responsive, mobile-first front-end web development. It contains CSS- and JavaScript-based design templates for typography, forms, buttons, navigation, and other interface components.',
                'image' => 'bootstrap-post.jpg'
            ],
            [
                'title' => 'Modern Web Development Trends',
                'description' => 'The web development landscape is constantly evolving. From new frameworks to improved performance techniques, staying up-to-date with the latest trends is crucial for any developer. This post explores the most important trends in 2024.',
                'image' => 'trends-post.jpg'
            ],
            [
                'title' => 'Mastering PHP Best Practices',
                'description' => 'PHP is a popular general-purpose scripting language that is especially suited to web development. Fast, flexible and pragmatic, PHP powers everything from your blog to the most popular websites in the world.',
                'image' => 'php-post.jpg'
            ],
            [
                'title' => 'The Future of Web Development',
                'description' => 'As technology continues to advance, web development is becoming more sophisticated and user-friendly. This post discusses emerging technologies and how they will shape the future of web development.',
                'image' => 'future-post.jpg'
            ]
        ];

        foreach ($posts as $post) {
            Post::create($post);
        }
    }
}
