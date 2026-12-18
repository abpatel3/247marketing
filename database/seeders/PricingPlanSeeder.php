<?php

namespace Database\Seeders;

use App\Models\PricingPlan;
use Illuminate\Database\Seeder;

class PricingPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'SALES ACCELERATOR',
                'billing_cycle' => 'annual',
                'is_recommended' => true,
                'price' => '₹16,000',
                'period' => '/ year',
                'gst_note' => '+ 18% GST applicable',
                'description' => 'WhatsApp + CRMx24x7 yearly suite for scaling teams.',
                'features' => [
                    'Exclusive CRMx24x7 access',
                    'Official WhatsApp Cloud API',
                    'Multi-agent team inbox',
                    '365 days validity',
                ],
                'cta_text' => 'Get it now',
                'sort_order' => 1,
            ],
            [
                'name' => 'LEAD AUTOMATION',
                'billing_cycle' => 'annual',
                'is_recommended' => false,
                'price' => '₹10,000',
                'period' => '/ year',
                'gst_note' => '+ 18% GST applicable',
                'description' => 'Always-on automated WhatsApp campaigns and lead capture.',
                'features' => [
                    'Automated lead follow-ups',
                    'Official WhatsApp Cloud API',
                    'Multi-agent team inbox',
                    '365 days validity',
                ],
                'cta_text' => 'Get it now',
                'sort_order' => 2,
            ],
            [
                'name' => 'WHATS+CRM MONTHLY',
                'billing_cycle' => 'monthly',
                'is_recommended' => false,
                'price' => '₹1,600',
                'period' => '/ month',
                'gst_note' => '+ 18% GST applicable',
                'description' => 'Flexible monthly WhatsApp automation paired with CRMx24x7.',
                'features' => [
                    'Whats+CRM monthly access',
                    'Official WhatsApp Cloud API',
                    'Multi-agent team inbox',
                    '30 days validity',
                ],
                'cta_text' => 'Get it now',
                'sort_order' => 3,
            ],
            [
                'name' => 'GROWTH BOOSTER',
                'billing_cycle' => 'monthly',
                'is_recommended' => false,
                'price' => '₹999',
                'period' => '/ month',
                'gst_note' => '+ 18% GST applicable',
                'description' => 'Monthly client management, payments, and WhatsApp automation.',
                'features' => [
                    'Client & payment tracking',
                    'Automated WhatsApp replies',
                    'Bulk template campaigns',
                    '30 days validity',
                ],
                'cta_text' => 'Get it now',
                'sort_order' => 4,
            ],
        ];

        foreach ($plans as $plan) {
            PricingPlan::updateOrCreate(
                ['name' => $plan['name']],
                array_merge($plan, ['is_active' => true])
            );
        }
    }
}
