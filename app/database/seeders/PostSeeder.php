<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Post;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title' => 'Collaboration through advanced technology touch base UI',
                'excerpt' => 'Baseline the procedure and samepage your department. Golden goose.',
                'content' => '<p>Baseline the procedure and samepage your department. Golden goose. In an ideal world ...</p>',
                'category' => 'Business Study, Management',
                'featured_image' => 'site/industrio/img/blog-1-1.jpg',
            ],
            [
                'title' => 'Lean into that problem proceduralize. Blue money this proposal is',
                'excerpt' => 'In an ideal world i also believe it\'s important for every member to be involved.',
                'content' => '<p>In an ideal world i also believe it\'s important for every member to be involved...</p>',
                'category' => 'Business Study, Management',
                'featured_image' => 'site/industrio/img/blog-1-2.jpg',
            ],
            [
                'title' => 'Start it as an S corporation, unless you have to issue stock...',
                'excerpt' => 'As much as you can reasonably afford, and in an amount to...',
                'content' => '<p>As much as you can reasonably afford, and in an amount to...</p>',
                'category' => 'Management',
                'featured_image' => 'site/industrio/img/blog-1-3.jpg',
            ],
        ];

        foreach ($posts as $p) {
            $slug = Str::slug($p['title']);
            Post::updateOrCreate(
                ['slug' => $slug],
                array_merge($p, [
                    'title' => $p['title'],
                    'slug' => $slug,
                    'status' => 'published',
                    'published_at' => now()->subDays(rand(1, 30)),
                ])
            );
        }
    }
}

