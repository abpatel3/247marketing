<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'Rakshit Gadhvi',
                'role' => 'E-commerce Consultant',
                'quote' => '247Marketing has made customer communication much easier for our business. We can manage campaigns, send updates, and stay connected with customers from one platform.',
                'image_path' => 'assets/figma/381eb758-7fb7-4dce-bc06-d23f34398521.png',
                'sort_order' => 1,
            ],
            [
                'name' => 'Priya Faldu',
                'role' => 'Business Owner',
                'quote' => '247Marketing has made customer communication much easier for our business. We can manage campaigns, send updates, and stay connected with customers from one platform.',
                'image_path' => 'assets/figma/5de7ff41-fe8d-46f7-9028-55b3cd0c93e3.png',
                'sort_order' => 2,
            ],
            [
                'name' => 'Karan Gohil',
                'role' => 'Marketing Manager',
                'quote' => 'The campaign management tools have simplified our marketing activities. Scheduling messages and tracking campaign performance is now much more convenient.',
                'image_path' => 'assets/figma/5bec2785-cb66-4601-a543-1cdd30690df8.png',
                'sort_order' => 3,
            ],
            [
                'name' => 'Karan Gohil',
                'role' => 'Customer Support Manager',
                'quote' => 'Managing multiple customer conversations is much easier now. The shared inbox helps our team stay organized and respond to customer inquiries without missing important messages.',
                'image_path' => 'assets/figma/3bcc5b2b-4c20-4b09-840a-5ae35e86a6f9.png',
                'sort_order' => 4,
            ],
        ];

        foreach ($items as $item) {
            Testimonial::updateOrCreate(
                ['name' => $item['name'], 'role' => $item['role']],
                array_merge($item, ['is_active' => true])
            );
        }
    }
}
