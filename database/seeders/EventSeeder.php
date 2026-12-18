<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'slug' => 'whatsapp-business-api-masterclass-scaling-campaigns',
                'title' => 'WhatsApp Business API Masterclass: Scaling Campaigns Without Markups',
                'status_type' => 'upcoming',
                'is_featured' => true,
                'badge' => 'FEATURED LIVE WEBINAR',
                'event_date' => '2027-01-22',
                'time_label' => '4:00 PM - 5:00 PM IST',
                'location_meta' => 'Online • 4:00 PM - 5:00 PM IST',
                'host_name' => '24/7 Marketing Product Team',
                'host_note' => 'Live Q&A + Interactive Flow Walkthrough',
                'description' => 'Learn how to structure approved Marketing & Utility templates, automate lead follow-ups from website enquiries, and manage team conversations in one shared inbox.',
                'image_path' => 'assets/products/bulk-messaging/hero-bulk-messaging.jpg',
                'cta_text' => 'Reserve Your Seat',
                'sort_order' => 1,
            ],
            [
                'slug' => 'building-no-code-ai-chatbots-flow-maker-journeys',
                'title' => 'Building No-Code AI Chatbots & Flow Maker Journeys',
                'status_type' => 'upcoming',
                'is_featured' => false,
                'badge' => 'HANDS-ON WORKSHOP',
                'event_date' => '2027-02-06',
                'time_label' => '3:30 PM IST • 45 Mins',
                'location_meta' => 'Online • 3:30 PM IST • 45 Mins',
                'host_name' => '24/7 Marketing Automation Team',
                'host_note' => null,
                'description' => 'A practical walkthrough on setting up automated replies for peak hours, qualifying leads, and routing high-intent chats to sales reps.',
                'image_path' => 'assets/products/flow-maker/hero-flow-maker.jpg',
                'cta_text' => 'Register Now',
                'sort_order' => 2,
            ],
            [
                'slug' => 'india-d2c-retail-growth-summit-booth-b14',
                'title' => 'India D2C & Retail Growth Summit — Booth #B14',
                'status_type' => 'upcoming',
                'is_featured' => false,
                'badge' => 'IN-PERSON EXPO',
                'event_date' => '2027-02-19',
                'time_label' => '10:00 AM - 6:00 PM IST',
                'location_meta' => 'Mumbai • 10:00 AM - 6:00 PM IST',
                'host_name' => '24/7 Marketing Growth Team',
                'host_note' => null,
                'description' => 'Meet the 24/7 Marketing team in person for live demos of bulk campaign analytics, cart recovery flows, and official Cloud API onboarding.',
                'image_path' => 'assets/solutions/retail/hero-retail.jpg',
                'cta_text' => 'Book Booth Meeting',
                'sort_order' => 3,
            ],
            [
                'slug' => 'gujarat-tech-expo-2026',
                'title' => 'Gujarat Tech Expo 2026',
                'status_type' => 'past',
                'is_featured' => false,
                'badge' => 'IN-PERSON EXPO',
                'event_date' => '2026-11-14',
                'time_label' => '10:00 AM - 6:00 PM IST',
                'location_meta' => 'Ahmedabad, Gujarat • Booth #A51',
                'location_short' => 'Ahmedabad, Gujarat',
                'booth_label' => '24/7 Marketing • Booth #A51',
                'visitors_badge' => '400+ Booth Visitors',
                'venue' => 'GUCEC - Gujarat University Convention & Exhibition Centre, Ahmedabad, Gujarat',
                'host_name' => '24/7 Marketing Product Team',
                'host_note' => null,
                'description' => 'How 400+ business owners, D2C founders, and agency teams explored zero-markup Meta conversation billing, no-code Flow Maker journeys, and multi-agent inbox routing in Ahmedabad.',
                'overview' => "At Gujarat Tech Expo 2026, the 24/7 Marketing team hosted a full-day interactive booth dedicated to helping growing businesses move beyond manual WhatsApp Business App workflows. Visitors saw firsthand how official Cloud API onboarding, automated lead qualification, and shared team inboxes work together in one place.",
                'show_takeaways' => true,
                'takeaways_heading' => 'Three Key Takeaways from the Showcase',
                'takeaways' => [
                    ['title' => 'Zero-Markup Meta Conversation Billing', 'desc' => 'Businesses compared their existing per-message markups against transparent Meta Marketing, Utility, and Authentication rates—identifying immediate monthly savings on high-volume campaigns.'],
                    ['title' => 'Multi-Agent Shared Inbox in Real Time', 'desc' => 'Teams tested live conversation assignment, internal agent notes, and status tags so sales and support reps never lose track of incoming website or ad leads.'],
                    ['title' => 'No-Code Flow Maker for Instant Lead Capture', 'desc' => 'Founders built 3-step automated qualification journeys in under five minutes—capturing product interest, budget, and preferred callback times automatically.'],
                ],
                'show_numbers' => true,
                'numbers_heading' => 'Expo by the Numbers',
                'numbers' => [
                    ['value' => '4,800+', 'label' => 'Number of Visitors', 'desc' => 'Founders, D2C operators, and marketing teams across Gujarat.'],
                    ['value' => '32+', 'label' => 'Number of Speakers', 'desc' => 'Industry leaders sharing live automation and WhatsApp growth playbooks.'],
                    ['value' => '85+', 'label' => 'Number of Exhibitors', 'desc' => 'SaaS platforms, commerce enablers, and official API partners.'],
                ],
                'show_gallery' => true,
                'gallery_heading' => 'Photos from Booth #A51',
                'gallery_images' => [
                    'assets/products/bulk-messaging/hero-bulk-messaging.jpg',
                    'assets/products/flow-maker/hero-flow-maker.jpg',
                    'assets/solutions/retail/hero-retail.jpg',
                    'assets/solutions/education/hero-education.jpg',
                    'assets/solutions/real-estate/hero-real-estate.jpg',
                    'assets/solutions/travel/hero-travel.jpg',
                ],
                'sidebar_cta_title' => 'Missed us at the Expo?',
                'sidebar_cta_desc' => 'Book a private 15-minute live walkthrough with our product specialists and see the exact booth demos tailored to your business.',
                'sidebar_cta_btn' => 'Book a 1-on-1 Demo',
                'image_path' => 'assets/products/bulk-messaging/hero-bulk-messaging.jpg',
                'cta_text' => 'View Event Highlights',
                'sort_order' => 4,
            ],
            [
                'slug' => 'whatsapp-automation-for-education-admissions-2026',
                'title' => 'WhatsApp Automation for Education Admissions & Counselling',
                'status_type' => 'past',
                'is_featured' => false,
                'badge' => 'PAST WEBINAR',
                'event_date' => '2026-11-14',
                'time_label' => '4:00 PM IST • 50 Mins',
                'location_meta' => 'Recorded Session • On-Demand',
                'host_name' => '24/7 Marketing Product Team',
                'host_note' => null,
                'description' => 'How coaching institutes and colleges automate admission enquiries, brochure sharing, and fee reminders using Official WhatsApp Cloud API.',
                'image_path' => 'assets/solutions/education/hero-education.jpg',
                'cta_text' => 'Request Recording',
                'sort_order' => 4,
            ],
            [
                'slug' => 'real-estate-lead-qualification-playbook-2026',
                'title' => 'Real Estate Lead Qualification & Site Visit Automation Playbook',
                'status_type' => 'past',
                'is_featured' => false,
                'badge' => 'PAST WORKSHOP',
                'event_date' => '2026-10-25',
                'time_label' => '5:00 PM IST • 45 Mins',
                'location_meta' => 'Recorded Session • On-Demand',
                'host_name' => '24/7 Marketing Solutions Team',
                'host_note' => null,
                'description' => 'Walkthrough of automated property brochure delivery, budget filtering, and Google Maps site-visit reminders for real estate teams.',
                'image_path' => 'assets/solutions/real-estate/hero-real-estate.jpg',
                'cta_text' => 'Request Recording',
                'sort_order' => 5,
            ],
        ];

        foreach ($events as $item) {
            Event::updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['is_active' => true])
            );
        }
    }
}
