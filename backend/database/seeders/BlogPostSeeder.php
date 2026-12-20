<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\BlogPost;
use Illuminate\Database\Seeder;

class BlogPostSeeder extends Seeder
{
    public function run(): void
    {
        if (BlogPost::query()->exists()) {
            return;
        }

        $posts = [
            [
                'slug' => 'integrating-ams-and-plc-retrofits-for-trading-vessels',
                'title' => 'Integrating Alarm Monitoring Systems (AMS) During Vessel Retrofits',
                'category' => 'Marine & Industrial Automation',
                'excerpt' => 'How structured field-signal assessment, PLC configuration, and HMI verification keep retrofit downtime predictable during port stays.',
                'body' => '<h2>Assessing Existing Equipment and Interfaces</h2><p>When upgrading an onboard Alarm Monitoring System (AMS) or PLC/SCADA installation, the first step is mapping existing field instruments, cabling, and communication interfaces to determine which components can be retained and where upgrades are required.</p><h3>Key Commissioning Checks</h3><ul><li>Field-signal and I/O channel verification across machinery spaces</li><li>Operator display graphics and alarm annunciation testing</li><li>Event history logging for post-fault investigation</li></ul>',
                'author_name' => 'HMX Engineering Team',
                'reading_minutes' => 4,
                'is_featured' => true,
                'is_published' => true,
                'published_at' => now()->subDays(3),
                'meta_title' => 'Integrating AMS During Vessel Retrofits | HMX Marine',
                'meta_description' => 'Field-signal assessment, PLC configuration, and HMI verification for Alarm Monitoring System (AMS) retrofits.',
            ],
            [
                'slug' => 'in-house-ai-for-cctv-fire-smoke-and-fault-diagnosis',
                'title' => 'Using Shipboard CCTV Feeds and Alarm Histories for Early Fault & Safety Alerts',
                'category' => 'AI Solutions',
                'excerpt' => 'Combining computer vision for fire, smoke, and PPE monitoring with historical machinery trends to help crews respond earlier.',
                'body' => '<h2>Operational AI Scoped Around Real Shipboard Data</h2><p>Our in-house AI applications analyze existing camera feeds, machinery alarms, and equipment readings to surface abnormal patterns before they escalate.</p><ul><li><strong>CCTV-Based Fire, Smoke &amp; PPE Monitoring:</strong> Visual alerts for smoke, flame, or missing helmets and eye protection in designated work areas.</li><li><strong>Energy Efficiency Monitoring:</strong> Tracking consumption across operating periods to spot higher-than-expected usage.</li><li><strong>Automated Fault Diagnosis:</strong> Giving engineers a clear view of what happened before, during, and after a fault.</li></ul>',
                'author_name' => 'HMX AI Team',
                'reading_minutes' => 3,
                'is_featured' => false,
                'is_published' => true,
                'published_at' => now()->subDay(),
                'meta_title' => 'Shipboard AI for Fire, Smoke & Fault Diagnosis | HMX Marine',
                'meta_description' => 'How HMX Marine combines CCTV computer vision and alarm histories for early safety alerts and fault diagnosis.',
            ],
        ];

        foreach ($posts as $post) {
            BlogPost::create($post);
        }
    }
}

