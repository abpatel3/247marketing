<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BlogAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_blog_listing_and_detail_pages_render(): void
    {
        $blog = Blog::create([
            'title' => 'Sample WhatsApp Playbook',
            'slug' => 'sample-whatsapp-playbook',
            'category' => 'Automation & AI',
            'read_time' => '4 min read',
            'published_at' => now()->toDateString(),
            'excerpt' => 'A short excerpt.',
            'intro' => ['Intro paragraph.'],
            'sections' => [
                ['id' => 'first-section', 'heading' => 'First Section', 'paragraphs' => ['Section body.']],
            ],
            'is_featured' => true,
            'is_published' => true,
        ]);

        $this->get('/blog')
            ->assertOk()
            ->assertSee('Sample WhatsApp Playbook');

        $this->get('/blog/' . $blog->slug)
            ->assertOk()
            ->assertSee('Sample WhatsApp Playbook')
            ->assertSee('First Section');
    }

    public function test_guest_is_redirected_from_admin_blogs(): void
    {
        $this->get('/admin/blogs')->assertRedirect('/admin/login');
    }

    public function test_admin_can_login_and_create_edit_and_delete_blog(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create([
            'email' => 'admin@247marketing.in',
            'is_admin' => true,
        ]);

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect('/admin/blogs');

        $upload = $this->actingAs($admin)
            ->postJson('/admin/blogs/upload-image', [
                'image' => UploadedFile::fake()->image('inline.jpg', 600, 400),
            ])
            ->assertOk()
            ->assertJsonStructure(['url']);

        $inlineUrl = $upload->json('url');

        $this->actingAs($admin)
            ->post('/admin/blogs', [
                'title' => 'New Dynamic Blog Post',
                'category' => 'Sales & Growth',
                'published_at' => '2026-12-15',
                'excerpt' => 'Dynamic excerpt here.',
                'content' => '<p>First intro paragraph.</p><p>Second intro paragraph.</p><h2>Key Strategy</h2><p>Strategy details here.</p><figure><img src="' . $inlineUrl . '" alt="Inline"></figure>',
                'meta_title' => 'Custom SEO Title | 247Marketing',
                'meta_description' => 'Custom SEO meta description for search engines.',
                'focus_keyword' => 'whatsapp strategy',
                'image' => UploadedFile::fake()->image('cover.jpg', 800, 500),
                'is_published' => '1',
            ])
            ->assertRedirect('/admin/blogs/1/edit');

        $blog = Blog::where('slug', 'new-dynamic-blog-post')->firstOrFail();
        $this->assertTrue($blog->is_published);
        $this->assertSame('1 min read', $blog->read_time);
        $this->assertCount(2, $blog->intro);
        $this->assertCount(1, $blog->sections);

        $this->get('/blog/new-dynamic-blog-post')
            ->assertOk()
            ->assertSee('New Dynamic Blog Post')
            ->assertSee('Key Strategy')
            ->assertSee('Custom SEO Title | 247Marketing')
            ->assertSee('Custom SEO meta description for search engines.')
            ->assertSee('application/ld+json');

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('/blog/new-dynamic-blog-post');

        $this->actingAs($admin)
            ->delete('/admin/blogs/' . $blog->id)
            ->assertRedirect('/admin/blogs');

        $this->assertDatabaseMissing('blogs', ['id' => $blog->id]);
    }
}
