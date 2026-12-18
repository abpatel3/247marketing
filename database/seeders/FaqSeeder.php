<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // Home Page selected FAQs
            [
                'category' => 'PAYMENTS',
                'question' => 'What payment methods do you support for collecting payments on WhatsApp?',
                'answer' => 'You can collect payments using UPI, WhatsApp Pay, Net Banking, Credit/Debit Cards, Razorpay, Instamojo, and more directly within the WhatsApp chat window.',
                'sort_order' => 1,
                'show_on_home' => true,
            ],
            [
                'category' => 'SUPPORT & MARKETING',
                'question' => 'Can I use this tool for customer support as well as marketing?',
                'answer' => 'Yes. 247Marketing includes both bulk broadcast campaigns and a shared multi-agent inbox with AI auto-replies so your sales and support teams can collaborate from a single WhatsApp number.',
                'sort_order' => 2,
                'show_on_home' => true,
            ],
            [
                'category' => 'ONBOARDING',
                'question' => 'Do I need a WhatsApp Business API account to use this platform?',
                'answer' => 'We help you set up and verify your official WhatsApp Business API account in minutes with 0% platform markup and direct Meta billing.',
                'sort_order' => 3,
                'show_on_home' => true,
            ],
            [
                'category' => 'MESSAGING LIMITS',
                'question' => 'Is sending texts limited?',
                'answer' => 'Messaging tiers scale automatically based on your Meta Business verification and quality rating, allowing you to reach thousands of opted-in customers reliably.',
                'sort_order' => 4,
                'show_on_home' => true,
            ],

            // Additional FAQ page items
            [
                'category' => 'GETTING STARTED',
                'question' => 'What is 247Marketing and how does it work?',
                'answer' => '247Marketing is an Official WhatsApp Business API platform that helps businesses send personalized campaigns, automate customer replies, build no-code conversation flows, and manage customer chats in a shared multi-agent inbox.',
                'sort_order' => 5,
                'show_on_home' => false,
            ],
            [
                'category' => 'ONBOARDING',
                'question' => 'Do I need the Official WhatsApp Business API to use 247Marketing?',
                'answer' => 'Yes, 247Marketing runs on the Official WhatsApp Business API. If you do not have an API account yet, our onboarding team guides you through Meta Business verification and sets up your number within minutes.',
                'sort_order' => 6,
                'show_on_home' => false,
            ],
            [
                'category' => 'PHONE NUMBER',
                'question' => 'Can I use my existing business phone number?',
                'answer' => 'Yes. You can connect an existing business phone number to the Official WhatsApp Business API, provided it is not currently active on the standard WhatsApp mobile or WhatsApp Business app.',
                'sort_order' => 7,
                'show_on_home' => false,
            ],
            [
                'category' => 'PRICING',
                'question' => 'How does Meta conversation pricing work?',
                'answer' => 'With 247Marketing, you get 0% platform markup on Meta conversation charges. You pay Meta directly for conversation categories (marketing, utility, authentication, and service) at official rates.',
                'sort_order' => 8,
                'show_on_home' => false,
            ],
            [
                'category' => 'CAMPAIGNS',
                'question' => 'Do I need approved message templates for bulk campaigns?',
                'answer' => 'Yes. Meta requires pre-approved message templates for outbound broadcast campaigns. You can create, submit, and track template approvals directly inside the 247Marketing dashboard.',
                'sort_order' => 9,
                'show_on_home' => false,
            ],
            [
                'category' => 'FLOW MAKER',
                'question' => 'Do I need coding skills to build WhatsApp flows?',
                'answer' => 'No coding skills are required. Our drag-and-drop visual Flow Maker lets you design triggers, interactive buttons, conditional branches, and automated actions in minutes.',
                'sort_order' => 10,
                'show_on_home' => false,
            ],
            [
                'category' => 'AI CHATBOT',
                'question' => 'How do I train the AI Chatbot on my business information?',
                'answer' => 'You can upload FAQs, product catalogs, or website URLs to train your AI Chatbot so it delivers instant, accurate answers to customer questions 24/7.',
                'sort_order' => 11,
                'show_on_home' => false,
            ],
            [
                'category' => 'SHARED INBOX',
                'question' => 'Can multiple team members reply from the same WhatsApp number?',
                'answer' => 'Yes. Our Multi-Agent Shared Inbox allows your entire sales and support team to collaborate on one official WhatsApp number with agent assignment and internal notes.',
                'sort_order' => 12,
                'show_on_home' => false,
            ],
            [
                'category' => 'ANALYTICS',
                'question' => 'Can I schedule WhatsApp campaigns and track performance?',
                'answer' => 'Yes. You can schedule broadcasts in advance and monitor real-time delivery rates, read receipts, reply rates, and link clicks from the Analytics Dashboard.',
                'sort_order' => 13,
                'show_on_home' => false,
            ],
            [
                'category' => 'AUTOMATION',
                'question' => 'Can WhatsApp work alongside Email and Voice automation?',
                'answer' => 'Yes. 247Marketing unifies WhatsApp, Email, and Voice automation so you can trigger multi-channel follow-ups and keep customer communication consistent across every touchpoint.',
                'sort_order' => 14,
                'show_on_home' => false,
            ],
        ];

        foreach ($items as $item) {
            Faq::updateOrCreate(
                ['question' => $item['question']],
                array_merge($item, ['is_active' => true])
            );
        }
    }
}
