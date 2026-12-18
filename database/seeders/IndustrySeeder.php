<?php

namespace Database\Seeders;

use App\Models\Industry;
use Illuminate\Database\Seeder;

class IndustrySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'number' => '01',
                'title' => 'Retail & D2C',
                'description' => 'Announce product launches, share exclusive offers, and keep customers engaged after purchases.',
                'footer_text' => 'Automated launches & post-purchase flows',
                'image_path' => 'assets/industries/01-retail-d2c.jpg',
                'border_color' => 'border-brand-green',
                'sort_order' => 1,
            ],
            [
                'number' => '02',
                'title' => 'Automotive & Dealerships',
                'description' => 'Send service reminders, promote new models, and follow up with test-drive leads.',
                'footer_text' => 'Test drive bookings & service reminders',
                'image_path' => 'assets/industries/02-automotive.jpg',
                'border_color' => 'border-[#4bc879]',
                'sort_order' => 2,
            ],
            [
                'number' => '03',
                'title' => 'Travel & Tourism',
                'description' => 'Promote travel packages, share booking confirmations, and keep travelers updated throughout their journeys.',
                'footer_text' => 'Booking updates & travel assistance',
                'image_path' => 'assets/industries/03-travel.jpg',
                'border_color' => 'border-brand-green',
                'sort_order' => 3,
            ],
            [
                'number' => '04',
                'title' => 'Wellness & Fitness',
                'description' => 'Manage appointments, share fitness plans, and keep members motivated with timely reminders.',
                'footer_text' => 'Appointment & Member Reminders',
                'image_path' => 'assets/industries/04-wellness.jpg',
                'border_color' => 'border-[#4bc879]',
                'sort_order' => 4,
            ],
            [
                'number' => '05',
                'title' => 'Accounting & Tax',
                'description' => 'Send payment reminders, share document requests, and keep clients informed about important deadlines.',
                'footer_text' => 'Document requests & deadline alerts',
                'image_path' => 'assets/industries/05-accounting.jpg',
                'border_color' => 'border-brand-green',
                'sort_order' => 5,
            ],
            [
                'number' => '06',
                'title' => 'Education & Coaching',
                'description' => 'Share course information, manage student enquiries, and send admission and class reminders.',
                'footer_text' => 'Admission enquiries & class notifications',
                'image_path' => 'assets/industries/06-education.jpg',
                'border_color' => 'border-[#4bc879]',
                'sort_order' => 6,
            ],
            [
                'number' => '07',
                'title' => 'Home Services & Maintenance',
                'description' => 'Handle service requests, confirm appointments, and keep customers updated on job progress.',
                'footer_text' => 'Service bookings & appointment updates',
                'image_path' => 'assets/industries/07-home-services.jpg',
                'border_color' => 'border-brand-green',
                'sort_order' => 7,
            ],
            [
                'number' => '08',
                'title' => 'NBFCs & Microfinance',
                'description' => 'Engage potential borrowers, share application updates, and send payment and repayment reminders.',
                'footer_text' => 'Loan enquiries & repayment reminders',
                'image_path' => 'assets/industries/08-nbfcs.jpg',
                'border_color' => 'border-[#4bc879]',
                'sort_order' => 8,
            ],
            [
                'number' => '09',
                'title' => 'Marketing Agencies',
                'description' => 'Manage client conversations, share campaign updates, and automate lead follow-ups.',
                'footer_text' => 'Lead nurturing & campaign notifications',
                'image_path' => 'assets/industries/09-marketing-agencies.jpg',
                'border_color' => 'border-brand-green',
                'sort_order' => 9,
            ],
            [
                'number' => '10',
                'title' => 'SaaS & Tech',
                'description' => 'Automate user onboarding, share product updates, and provide instant assistance to customers.',
                'footer_text' => 'User onboarding & product notifications',
                'image_path' => 'assets/industries/10-saas-tech.jpg',
                'border_color' => 'border-[#4bc879]',
                'sort_order' => 10,
            ],
            [
                'number' => '11',
                'title' => 'Event Management',
                'description' => 'Promote upcoming events, manage registrations, and send attendees timely event updates.',
                'footer_text' => 'Event registrations & attendee notifications',
                'image_path' => 'assets/industries/11-event-management.jpg',
                'border_color' => 'border-brand-green',
                'sort_order' => 11,
            ],
        ];

        foreach ($items as $item) {
            Industry::updateOrCreate(
                ['number' => $item['number'], 'title' => $item['title']],
                array_merge($item, ['is_active' => true])
            );
        }
    }
}
