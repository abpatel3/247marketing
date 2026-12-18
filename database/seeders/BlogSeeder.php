<?php

namespace Database\Seeders;

use App\Models\Blog;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $articles = config('blog.articles', []);

        foreach ($articles as $article) {
            Blog::updateOrCreate(
                ['slug' => $article['slug']],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'read_time' => $article['read_time'] ?? '5 min read',
                    'published_at' => ! empty($article['published_at'])
                        ? Carbon::parse($article['published_at'])->toDateString()
                        : now()->toDateString(),
                    'excerpt' => $article['excerpt'],
                    'image' => $article['image'] ?? null,
                    'intro' => $article['intro'] ?? [],
                    'sections' => $article['sections'] ?? [],
                    'cta_title' => $article['cta_title'] ?? 'Personalize at Scale',
                    'cta_desc' => $article['cta_desc'] ?? 'Connect your Official WhatsApp Business API in minutes with dynamic variables and automated flows.',
                    'is_featured' => (bool) ($article['featured'] ?? false),
                    'is_published' => true,
                ]
            );
        }
    }
}
