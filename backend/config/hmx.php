<?php

return [

    // Next.js public site — CORS origin and revalidation target.
    'frontend_url' => rtrim((string) env('FRONTEND_URL', 'http://localhost:3000'), '/'),

    // Fallback alert inbox if the CMS setting is empty.
    'alert_email' => env('HMX_ALERT_EMAIL', 'Info@hmxmarine.com'),

    'revalidate' => [
        'url' => env('NEXT_REVALIDATE_URL'),
        'secret' => env('NEXT_REVALIDATE_SECRET'),
        'timeout' => 5,
    ],

    'whatsapp' => [
        // Optional WhatsApp Cloud API — wa.me deep links work without these.
        'cloud_token' => env('WHATSAPP_CLOUD_TOKEN'),
        'cloud_phone_number_id' => env('WHATSAPP_CLOUD_PHONE_NUMBER_ID'),
        'cloud_api_version' => env('WHATSAPP_CLOUD_API_VERSION', 'v21.0'),
    ],

    'media' => [
        'disk' => 'public',
        'image_max_kb' => 12 * 1024,
        'document_max_kb' => 20 * 1024,
        'image_widths' => [480, 960, 1600, 2400],
        'webp_quality' => 80,
        // Accepted uploads, verified by magic bytes (finfo), not by extension or client MIME.
        'image_mimes' => ['image/jpeg', 'image/png', 'image/webp'],
        'document_mimes' => ['application/pdf'],
    ],

    'rfq' => [
        'attachment_disk' => 'local', // private — never web-served
        'attachment_max_kb' => 10 * 1024,
        'attachment_mimes' => [
            'pdf' => ['application/pdf'],
            'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip', 'application/octet-stream'],
            'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/octet-stream'],
        ],
        'categories' => [
            'Marine & Industrial Automation',
            'Electrical Engineering & Project Execution',
            'Troubleshooting & Technical Support',
            'AI Solutions for Marine & Industrial Operations',
            'Marine Spare Parts Supply',
            'Road Transportation in the UAE',
            'Other',
        ],
    ],
];
