<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\GlobalSetting;
use Illuminate\Database\Seeder;

class GlobalSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Company
            ['company', 'company_name', 'Humaex Shipping Services LLC', 'string', 'Legal company name'],
            ['company', 'company_brand', 'HMX Marine', 'string', 'Brand name'],
            ['company', 'company_email', 'info@hmxmarine.com', 'email', 'Primary email'],
            ['company', 'company_phone', '971568177357', 'phone', 'Primary phone (international digits, no +)'],
            ['company', 'company_phone_display', '+971 56 817 7357', 'string', 'Phone as displayed'],
            ['company', 'office_location', 'Al Serkal Building, M Floor, Al Qiyadah, Dubai, UAE', 'string', 'Head office location / address'],
            ['company', 'service_area', 'Worldwide (Marine & Industrial)', 'string', 'Service coverage line'],
            ['company', 'port_desk_hours', '24/7 Technical & Port Desk', 'string', 'Desk availability'],
            ['company', 'website_url', 'https://www.humaex.com', 'url', 'Company website URL'],

            // Floating WhatsApp widget
            ['whatsapp', 'whatsapp_enabled', '1', 'bool', 'Show floating WhatsApp button'],
            ['whatsapp', 'whatsapp_phone_number', '971568177357', 'phone', 'WhatsApp number (international digits, no + or spaces)'],
            ['whatsapp', 'whatsapp_default_message', 'Hello HMX Marine, I would like to discuss an engineering, automation, AI, or spare parts requirement.', 'text', 'Pre-filled message'],
            ['whatsapp', 'whatsapp_button_label', 'WhatsApp Us', 'string', 'Button label'],

            // RFQ notifications
            ['notifications', 'rfq_alert_email', 'info@hmxmarine.com', 'email', 'Internal RFQ alert recipient'],
            ['notifications', 'rfq_client_confirmation', '1', 'bool', 'Email clients a ticket confirmation'],

            // SEO defaults
            ['seo', 'site_url', 'https://www.humaex.com', 'url', 'Canonical site URL'],
            ['seo', 'site_name', 'HMX Marine', 'string', 'Site name (OG / JSON-LD)'],
            ['seo', 'default_meta_description', 'HMX Marine delivers electrical engineering, automation, instrumentation, and AI solutions for vessels and industrial facilities worldwide.', 'text', 'Fallback meta description'],

            // Features & Navigation
            ['features', 'blog_enabled', '1', 'bool', 'Enable Blog page & menu link'],
            ['features', 'show_top_bar', '1', 'bool', 'Show top announcement bar in header'],
            ['features', 'show_port_clock', '1', 'bool', 'Show live UAE (GST) clock in header & contact'],
            ['features', 'show_quick_rfq', '1', 'bool', 'Show Quick RFQ section on Home page'],
            ['features', 'header_cta_enabled', '1', 'bool', 'Show CTA button in header'],
            ['features', 'header_cta_label', 'Send Inquiry', 'string', 'Header CTA button label'],

            // Theme colours
            ['theme', 'theme_primary_navy', '#0a4222', 'color', 'Primary theme color (backgrounds, headers, footers)'],
            ['theme', 'theme_accent_orange', '#ed9936', 'color', 'Signal orange (CTAs, accents, urgent calls)'],
            ['theme', 'theme_hull_green', '#0a4222', 'color', 'Hull green (logo — light surfaces only)'],
        ];

        $keys = array_column($settings, 1);
        GlobalSetting::whereNotIn('key', $keys)->delete();

        foreach ($settings as $i => [$group, $key, $value, $type, $label]) {
            GlobalSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'type' => $type, 'group' => $group, 'label' => $label, 'sort_order' => $i],
            );
        }
    }
}
