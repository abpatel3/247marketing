<?php

namespace Database\Seeders;

use App\Models\CaseStudy;
use Illuminate\Database\Seeder;

class CaseStudySeeder extends Seeder
{
    public function run(): void
    {
        $realEstate = [
            'slug' => 'real-estate',
            'badge' => 'Real Estate',
            'title' => 'Turn Property Enquiries into Valuable Buyer Relationships',
            'subtitle' => 'From property enquiries and brochure sharing to site visit scheduling and booking updates, WhatsApp helps real estate teams stay connected with prospective buyers at every stage.',
            'hero_image' => 'assets/solutions/real-estate/hero-real-estate.jpg',
            'intro' => "Buying or renting a property involves several questions, comparisons, and decisions. Prospective buyers and tenants want quick access to pricing, location details, floor plans, and site visit availability before they ever step onto a property.\n\nMost real estate enquiries arrive across websites, property portals, social media ads, and phone calls. When those conversations are handled manually or scattered across personal devices, response times slip and interested buyers lose momentum before a sales advisor even sees the enquiry.\n\nWith WhatsApp Business API, real estate teams can respond immediately, understand buyer preferences, share project details directly in chat, and keep every conversation organised from first enquiry through site visit and handover.",
            'sections' => [
                [
                    'heading' => 'Respond to Property Enquiries Faster',
                    'body' => "Property enquiries can arrive through websites, social media, advertisements, and property listing platforms at any hour of the day. Handling all these conversations manually makes it difficult for sales teams to respond consistently during peak campaign periods.\n\nWith WhatsApp automation, businesses can send an immediate initial response, collect basic enquiry details such as budget and preferred location, and guide potential buyers towards relevant property information without delay.\n\nInstead of waiting hours for a callback, a prospective buyer receives helpful context within seconds—keeping their interest active while your sales team prepares the next step.",
                ],
                [
                    'heading' => 'Help Buyers Find the Right Property',
                    'body' => "Every buyer has different requirements. Some look for a specific neighbourhood or proximity to schools and transit, while others prioritise budget, unit configuration, amenities, or long-term investment potential.\n\nBusinesses can use structured WhatsApp conversations to understand these buyer preferences upfront and share relevant property options tailored to what each prospect actually wants, rather than sending generic project lists.",
                ],
                [
                    'heading' => 'Share Property Information Directly',
                    'body' => "Potential buyers often request brochures, photos, floor plans, pricing sheets, and project highlights before deciding whether to visit a property in person.\n\nWhatsApp makes it easy to share these PDFs, images, and pricing details directly inside the same conversation thread, helping customers explore available options at their own pace without switching between emails and portals.",
                ],
                [
                    'heading' => 'Keep Potential Buyers Engaged',
                    'body' => "Property decisions take time. Interested buyers often need multiple conversations and family discussions before they are ready to schedule a site visit or make a booking decision.\n\nAutomated follow-ups help sales teams stay connected with prospective buyers by sharing construction milestones, new inventory availability, price updates, and timely reminders without manual chasing.",
                ],
                [
                    'heading' => 'Simplify Site Visit Coordination',
                    'body' => "Arranging property visits involves communicating available dates, confirming appointments, and sharing exact location directions. Back-and-forth calls often lead to missed slots or confusion on the day of the visit.\n\nWhatsApp streamlines site visit coordination by letting buyers pick a preferred slot, sending instant appointment confirmations, sharing Google Maps location pins, and delivering automated reminders before the visit.",
                ],
                [
                    'heading' => 'Manage Multiple Property Enquiries Together',
                    'body' => "Sales teams often handle enquiries for several residential and commercial projects at the same time. A shared team inbox helps advisors view and manage conversations from one verified WhatsApp number, assign leads by project or location, and keep every customer interaction organised.\n\nWhen a human advisor steps into the chat, they see the full conversation history—every question asked, every brochure shared, and every preference captured—so the buyer never has to repeat themselves.",
                ],
            ],
            'workflows_heading' => 'Where WhatsApp Fits Across the Real Estate Journey',
            'workflows_intro' => 'From the first ad click to post-booking updates, real estate teams use WhatsApp across ten core workflows:',
            'workflows' => [
                ['label' => 'Property Enquiries', 'description' => 'Respond to questions about residential properties, commercial spaces, pricing, locations, and availability.'],
                ['label' => 'Project Information Sharing', 'description' => 'Send project brochures, property images, floor plans, amenities, and construction updates.'],
                ['label' => 'Buyer Requirement Collection', 'description' => 'Understand customer preferences such as budget, preferred location, property type, and size.'],
                ['label' => 'Property Recommendations', 'description' => 'Share relevant property options based on the buyer’s stated requirements and preferences.'],
                ['label' => 'Site Visit Scheduling', 'description' => 'Coordinate property visits and send appointment confirmations and reminders.'],
                ['label' => 'Lead Follow-ups', 'description' => 'Reconnect with interested buyers who have requested property details or shown interest in a project.'],
                ['label' => 'New Project Announcements', 'description' => 'Inform prospective buyers about new launches, upcoming projects, and property availability.'],
                ['label' => 'Booking and Payment Updates', 'description' => 'Share booking confirmations, payment-related notifications, and important transaction updates.'],
                ['label' => 'Rental Property Enquiries', 'description' => 'Respond to questions about rental availability, monthly rent, property details, and viewing arrangements.'],
                ['label' => 'Customer Support', 'description' => 'Handle common questions related to documentation, amenities, project details, and property enquiries.'],
            ],
            'cta_title' => 'Automate Real Estate at Scale',
            'cta_description' => 'Connect your Official WhatsApp Business API in minutes with automated lead capture, brochure sharing, and site visit flows.',
            'faq_heading' => 'Real Estate FAQs',
            'faq_subtitle' => 'Common questions about using WhatsApp automation for property enquiries, brochure sharing, and site visits.',
            'faq_box_title' => 'Need a real estate workflow?',
            'faq_box_desc' => 'Our team can help you set up automated enquiry flows, brochure sharing, and site visit reminders for your projects.',
            'faqs' => [
                ['q' => 'How can real estate teams handle high enquiry volumes from property portals and ads?', 'a' => 'Automated WhatsApp flows reply within seconds to prospective buyers—collecting budget, location, and configuration preferences 24/7 before routing qualified leads to your advisors.'],
                ['q' => 'Can we share project brochures, floor plans, and price sheets automatically?', 'a' => 'Yes. You can configure flows to send PDF brochures, floor plan images, location pins, and pricing sheets automatically based on the buyer’s selected project.'],
                ['q' => 'How does site visit scheduling work on WhatsApp?', 'a' => 'Buyers pick a preferred date and time slot inside chat, receive instant confirmation with a Google Maps pin, and get automated reminders before the visit.'],
                ['q' => 'Can multiple sales advisors use one official WhatsApp number?', 'a' => 'Yes. Our Multi-Agent Shared Inbox lets your entire sales team manage leads from one verified number with project-based assignment and internal notes.'],
            ],
            'sort_order' => 1,
            'is_active' => true,
        ];

        $education = [
            'slug' => 'education',
            'badge' => 'Education',
            'title' => 'Make Student Communication Easier with WhatsApp',
            'subtitle' => 'From course enquiries and admission updates to class reminders and fee notifications, WhatsApp helps educational institutions stay connected with students and parents at every stage of their learning journey.',
            'hero_image' => 'assets/solutions/education/hero-education.jpg',
            'intro' => "Educational institutions handle hundreds of student and parent conversations every week across admissions, course counselling, fee reminders, and class announcements.\n\nWith WhatsApp Business API, schools, colleges, and coaching institutes can respond to enquiries instantly, share brochures and fee structures automatically, and keep students and parents updated without manual follow-up.",
            'sections' => [
                [
                    'heading' => 'Respond to Admission Enquiries Faster',
                    'body' => "During admission seasons, enquiry volumes spike across websites, social ads, and walk-ins. Automated WhatsApp flows greet prospective students within seconds and collect course interests, academic background, and preferred campus.",
                ],
                [
                    'heading' => 'Share Course Brochures & Fee Structures Automatically',
                    'body' => "Students and parents frequently ask for syllabi, fee breakdowns, scholarship details, and eligibility criteria. Deliver these PDFs and answers automatically inside WhatsApp without counsellor bottlenecks.",
                ],
                [
                    'heading' => 'Automate Fee Reminders & Class Notifications',
                    'body' => "Send timely fee due reminders, exam schedules, demo class links, and important parent announcements directly on WhatsApp where open rates are highest.",
                ],
            ],
            'workflows_heading' => 'Where WhatsApp Fits Across the Education Journey',
            'workflows_intro' => 'Educational institutions use 247Marketing across every student touchpoint:',
            'workflows' => [
                ['label' => 'Course Enquiries', 'description' => 'Answer questions about eligibility, syllabus, batch timings, and campus facilities automatically.'],
                ['label' => 'Brochure & Fee Sharing', 'description' => 'Deliver course PDFs, fee schedules, and scholarship guides directly in chat.'],
                ['label' => 'Fee & Exam Reminders', 'description' => 'Send automated payment reminders, hall ticket alerts, and timetable updates.'],
                ['label' => 'Counsellor Shared Inbox', 'description' => 'Route qualified student enquiries to the right admissions counsellor from one number.'],
            ],
            'cta_title' => 'Automate Education at Scale',
            'cta_description' => 'Connect your Official WhatsApp Business API in minutes with automated admission flows, brochure sharing, and fee reminders.',
            'faq_heading' => 'Education FAQs',
            'faq_subtitle' => 'Common questions about using WhatsApp automation for student admissions, fee reminders, and parent updates.',
            'faq_box_title' => 'Need an admissions workflow?',
            'faq_box_desc' => 'Our team can help you set up automated enquiry flows, brochure sharing, and fee reminders for your institution.',
            'faqs' => [
                ['q' => 'How can educational institutions handle high enquiry volumes during admissions?', 'a' => 'Automated WhatsApp flows reply within seconds to prospective students and parents—answering common questions about course eligibility, fees, duration, and application deadlines 24/7 before routing complex queries to counsellors.'],
                ['q' => 'Can we share course brochures, syllabi, and fee structures automatically?', 'a' => 'Yes. Automated flows can deliver course PDFs, fee structures, and admission checklists immediately when a student selects their program of interest.'],
                ['q' => 'How do automated fee reminders and payment updates work?', 'a' => 'You can schedule approved WhatsApp template reminders ahead of fee due dates and send instant payment confirmations.'],
                ['q' => 'Can multiple admissions counsellors use one official WhatsApp number?', 'a' => 'Yes. Multiple counsellors can collaborate from a single verified WhatsApp number using the Multi-Agent Shared Inbox.'],
            ],
            'sort_order' => 2,
            'is_active' => true,
        ];

        $retail = [
            'slug' => 'retail-d2c',
            'badge' => 'Retail & D2C',
            'title' => 'Turn Every Customer Interaction into a Better Shopping Experience',
            'subtitle' => 'Simplify product discovery, keep shoppers updated on orders and deliveries, verify COD orders, and bring back interested customers.',
            'hero_image' => 'assets/solutions/retail/hero-retail.jpg',
            'intro' => "Modern shoppers expect instant answers about product availability, sizing, delivery timelines, and return policies before placing an order.\n\nWith WhatsApp Business API, retail and D2C brands can showcase products, verify Cash-on-Delivery orders, send real-time shipping updates, and recover abandoned carts automatically.",
            'sections' => [
                [
                    'heading' => 'Simplify Product Discovery & Pre-Purchase Support',
                    'body' => "Shoppers often leave websites when they cannot find quick answers about sizes, stock, or delivery dates. Automated WhatsApp flows help customers browse collections and get instant answers in chat.",
                ],
                [
                    'heading' => 'Confirm COD Orders & Reduce RTO',
                    'body' => "Send automated Cash-on-Delivery confirmation prompts on WhatsApp right after checkout so buyers verify their order and address with one tap.",
                ],
                [
                    'heading' => 'Deliver Real-Time Order & Shipping Updates',
                    'body' => "Keep customers informed with order confirmations, dispatch alerts, tracking links, and delivery notifications directly on WhatsApp.",
                ],
            ],
            'workflows_heading' => 'Where WhatsApp Fits Across the Retail Journey',
            'workflows_intro' => 'Retail and D2C brands use 247Marketing across every stage of the shopping journey:',
            'workflows' => [
                ['label' => 'Product Enquiries', 'description' => 'Answer questions about sizes, pricing, availability, and product care automatically.'],
                ['label' => 'COD Verification', 'description' => 'Confirm Cash-on-Delivery orders with quick-reply buttons to reduce return-to-origin losses.'],
                ['label' => 'Order & Delivery Alerts', 'description' => 'Send automated invoices, dispatch updates, and tracking links.'],
                ['label' => 'Restock & Offer Broadcasts', 'description' => 'Re-engage past buyers with new arrivals, seasonal offers, and loyalty updates.'],
            ],
            'cta_title' => 'Automate Retail & D2C at Scale',
            'cta_description' => 'Connect your Official WhatsApp Business API in minutes with automated order alerts, COD confirmation, and product flows.',
            'faq_heading' => 'Retail & D2C FAQs',
            'faq_subtitle' => 'Common questions about using WhatsApp automation for e-commerce, D2C brands, and retail stores.',
            'faq_box_title' => 'Need a retail workflow?',
            'faq_box_desc' => 'Our team can help you set up COD verification, order notifications, and abandoned cart follow-ups.',
            'faqs' => [
                ['q' => 'Can WhatsApp help reduce COD return-to-origin (RTO)?', 'a' => 'Yes. Automated COD confirmation messages let buyers verify their order with a quick tap, helping filter out accidental or unconfirmed orders early.'],
                ['q' => 'Can we send automated order and shipping notifications?', 'a' => 'Yes. You can trigger order confirmation, dispatch, and delivery alerts automatically using approved WhatsApp templates.'],
            ],
            'sort_order' => 3,
            'is_active' => true,
        ];

        $travel = [
            'slug' => 'travel-hospitality',
            'badge' => 'Travel & Hospitality',
            'title' => 'Make Every Travel Experience More Convenient with WhatsApp',
            'subtitle' => 'Manage package enquiries, recommend destinations, share itineraries and booking confirmations, and send live travel reminders.',
            'hero_image' => 'assets/solutions/travel/hero-travel.jpg',
            'intro' => "Travellers expect fast responses when comparing holiday packages, confirming bookings, or checking itinerary details on the move.\n\nWith WhatsApp Business API, travel agencies and hospitality brands can capture trip preferences automatically, share PDF itineraries and vouchers in chat, and keep guests updated throughout their journey.",
            'sections' => [
                [
                    'heading' => 'Capture & Qualify Holiday Enquiries Faster',
                    'body' => "Collect destination, travel dates, group size, and budget preferences automatically through interactive WhatsApp flows before routing leads to your travel consultants.",
                ],
                [
                    'heading' => 'Share Itineraries, Tickets & Vouchers Directly',
                    'body' => "Send day-wise itineraries, hotel vouchers, flight tickets, and visa checklists directly inside the same WhatsApp thread so travellers have everything in one place.",
                ],
                [
                    'heading' => 'Send Live Trip Reminders & Concierge Support',
                    'body' => "Keep travellers informed with check-in reminders, pickup details, and 24/7 WhatsApp assistance during their trip.",
                ],
            ],
            'workflows_heading' => 'Where WhatsApp Fits Across the Travel Journey',
            'workflows_intro' => 'Travel and hospitality teams use 247Marketing across every guest touchpoint:',
            'workflows' => [
                ['label' => 'Package Enquiries', 'description' => 'Collect destination, dates, and budget preferences automatically 24/7.'],
                ['label' => 'Itinerary & Document Sharing', 'description' => 'Send brochures, custom itineraries, tickets, and hotel vouchers in chat.'],
                ['label' => 'Booking & Payment Updates', 'description' => 'Share instant booking confirmations and payment milestone reminders.'],
                ['label' => 'Pre-Trip & Check-In Alerts', 'description' => 'Send timely departure, pickup, and check-in reminders to travellers.'],
            ],
            'cta_title' => 'Automate Travel & Hospitality at Scale',
            'cta_description' => 'Connect your Official WhatsApp Business API in minutes with automated trip enquiry, itinerary sharing, and booking reminder flows.',
            'faq_heading' => 'Travel & Hospitality FAQs',
            'faq_subtitle' => 'Common questions about using WhatsApp automation for travel agencies, tour operators, and hotels.',
            'faq_box_title' => 'Need a travel workflow?',
            'faq_box_desc' => 'Our team can help you set up automated package enquiry, itinerary sharing, and booking reminder flows.',
            'faqs' => [
                ['q' => 'Can travel agencies collect trip requirements automatically on WhatsApp?', 'a' => 'Yes. Interactive flows can ask for destination, travel dates, number of travellers, and budget before assigning the lead to a travel advisor.'],
                ['q' => 'Can we share PDF itineraries and hotel vouchers in chat?', 'a' => 'Yes. You can send PDFs, images, location pins, and booking updates directly within the WhatsApp conversation.'],
            ],
            'sort_order' => 4,
            'is_active' => true,
        ];

        foreach ([$realEstate, $education, $retail, $travel] as $data) {
            CaseStudy::updateOrCreate(['slug' => $data['slug']], $data);
        }
    }
}
