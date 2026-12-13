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
            ['company', 'company_email', 'Info@hmxmarine.com', 'email', 'Primary email'],
            ['company', 'company_phone', '971568177357', 'phone', 'Primary phone (international digits, no +)'],
            ['company', 'company_phone_display', '+971-56 81 77 357', 'string', 'Phone as displayed'],
            ['company', 'office_location', 'United Arab Emirates', 'string', 'Office location / address'],
            ['company', 'service_area', 'UAE & Global Ports', 'string', 'Service coverage line'],
            ['company', 'port_desk_hours', '24/7 Port Desk', 'string', 'Port desk availability'],

            // Floating WhatsApp widget
            ['whatsapp', 'whatsapp_enabled', '1', 'bool', 'Show floating WhatsApp button'],
            ['whatsapp', 'whatsapp_phone_number', '971568177357', 'phone', 'WhatsApp number (international digits, no + or spaces)'],
            ['whatsapp', 'whatsapp_default_message', 'Hello HMX Marine, I need assistance for vessel ___ at port ___.', 'text', 'Pre-filled message'],
            ['whatsapp', 'whatsapp_button_label', '24/7 Port & Marine Desk', 'string', 'Button label'],

            // RFQ notifications
            ['notifications', 'rfq_alert_email', 'Info@hmxmarine.com', 'email', 'Internal RFQ alert recipient'],
            ['notifications', 'rfq_client_confirmation', '1', 'bool', 'Email clients a ticket confirmation'],

            // SEO defaults
            ['seo', 'site_url', 'https://hmxmarine.com', 'url', 'Canonical site URL'],
            ['seo', 'site_name', 'HMX Marine', 'string', 'Site name (OG / JSON-LD)'],
            ['seo', 'default_meta_description', 'HMX Marine (Humaex Shipping Services LLC) — marine electrical & automation, Pre-AMSA / Pre-USCG vessel inspection, and marine spare parts & ship stores for UAE and global ports.', 'text', 'Fallback meta description'],

            // Theme colours
            ['theme', 'theme_primary_navy', '#0b1f3a', 'color', 'Primary navy (backgrounds, headers, footers)'],
            ['theme', 'theme_accent_orange', '#ed9936', 'color', 'Signal orange (CTAs, accents, urgent port calls)'],
            ['theme', 'theme_hull_green', '#0a4222', 'color', 'Hull green (compliance marks, logo — light surfaces only)'],
        ];

        foreach ($settings as $i => [$group, $key, $value, $type, $label]) {
            GlobalSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'type' => $type, 'group' => $group, 'label' => $label, 'sort_order' => $i],
            );
        }
    }
}
