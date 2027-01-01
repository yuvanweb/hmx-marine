<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $keepSlugs = ['home', 'about', 'services', 'ai-solutions', 'blog', 'contact'];
        Page::whereNotIn('slug', $keepSlugs)->delete();

        $pages = [
            [
                'slug' => 'home',
                'route_path' => '/',
                'nav_label' => 'Home',
                'eyebrow' => 'Humaex Shipping Services LLC',
                'title' => 'Marine & Industrial Engineering, Automation and AI',
                'lead' => 'HMX Marine delivers electrical engineering, automation, instrumentation, and AI solutions for vessels and industrial facilities worldwide. We support new installations, retrofits, and system upgrades, from initial assessment and design through installation, testing, and commissioning.',
                'body' => '<p>Through Humaex Shipping Services, we also provide onboard, on-site, and remote troubleshooting, source marine spare parts worldwide, and coordinate road transportation across the UAE.</p>',
                'sections' => [
                    'hero' => [
                        'primary_cta' => 'Explore Services',
                        'secondary_cta' => 'Contact Us',
                    ],
                    'humaex' => [
                        'title' => 'Humaex Shipping Services',
                        'text' => 'Through Humaex Shipping Services, we also provide onboard, on-site, and remote troubleshooting, source marine spare parts worldwide, and coordinate road transportation across the UAE.',
                    ],
                    'services' => [
                        'title' => 'Our Services',
                    ],
                    'workflow' => [
                        'title' => 'Execution Workflow',
                    ],
                    'featured' => [
                        'title' => 'Detailed Service Capabilities',
                    ],
                    'quick_rfq' => [
                        'title' => 'Request Engineering or Supply Support',
                        'text' => 'Share your vessel or facility details, project scope, or spare parts requirements — our engineering team will respond promptly.',
                    ],
                ],
                'meta_title' => 'HMX Marine | Marine & Industrial Engineering, Automation and AI',
                'meta_description' => 'HMX Marine delivers electrical engineering, automation, instrumentation, and AI solutions for vessels and industrial facilities worldwide.',
            ],
            [
                'slug' => 'about',
                'route_path' => '/about',
                'nav_label' => 'About Us',
                'eyebrow' => 'About HMX Marine',
                'title' => 'Our Story',
                'lead' => 'HMX Marine brings 18 years of hands-on marine industry experience to electrical and automation projects. We work with shipowners, ship managers, shipyards, and industrial operators to design, integrate, and maintain the systems their teams rely on to run equipment, monitor operating conditions, and respond to faults.',
                'body' => '<p>Our work covers electrical and control system design, technical documentation, approval coordination, cable routing, panel and field installation, instrumentation, testing, and commissioning. We take on individual system upgrades as well as projects that bring several electrical and automation systems together. We also develop AI applications in-house for marine and industrial operations, with a focus on energy efficiency, safety monitoring, and equipment diagnostics.</p>',
                'sections' => [
                    'vision' => [
                        'title' => 'Our Vision',
                        'text' => 'To establish HMX Marine as a leading global partner in marine electrical engineering, automation and instrumentation. We aim to develop AI technologies that use shipboard instrument data to help crews detect abnormal conditions earlier, diagnose faults and operate vessels more reliably.',
                    ],
                    'mission' => [
                        'title' => 'Our Mission',
                        'text' => 'To deliver the complete electrical, automation and instrumentation scope for vessel newbuilds, retrofits and upgrades worldwide. We support shipowners, shipyards and fleet operators from system design, equipment layouts and engineering documentation through onboard installation, cabling and termination, field instrument installation and calibration, PLC and SCADA integration, loop checks, testing, commissioning and handover.',
                        'ai_note' => 'We develop AI applications that combine instrument readings, machinery alarms and camera feeds to improve onboard monitoring and help engineers troubleshoot equipment faults.',
                    ],
                ],
                'meta_title' => 'Our Story | HMX Marine',
                'meta_description' => 'HMX Marine brings 18 years of hands-on marine industry experience to electrical, automation, instrumentation, and AI projects worldwide.',
            ],
            [
                'slug' => 'services',
                'route_path' => '/services',
                'nav_label' => 'Services',
                'eyebrow' => 'Engineering, Automation, Support & Logistics',
                'title' => 'Our Services',
                'lead' => 'Electrical engineering, automation, instrumentation, troubleshooting, spare parts supply, and UAE road transportation for vessels, shipyards, and industrial facilities worldwide.',
                'body' => null,
                'sections' => [
                    'overview' => [
                        'title' => 'Service Divisions',
                    ],
                    'request' => [
                        'label' => 'Request Support',
                    ],
                ],
                'meta_title' => 'Our Services | HMX Marine',
                'meta_description' => 'Marine & industrial automation, electrical engineering, troubleshooting, spare parts supply, and UAE road transportation.',
            ],
            [
                'slug' => 'ai-solutions',
                'route_path' => '/ai-solutions',
                'nav_label' => 'AI Solutions',
                'is_published' => false,
                'eyebrow' => 'In-House AI Development',
                'title' => 'AI Solutions for Marine & Industrial Operations',
                'lead' => 'We develop AI applications in-house that use CCTV feeds, alarms, and equipment data to support operational decisions. Our focus areas include early fire and smoke alerts, personal protective equipment monitoring, energy-use analysis, and automated fault diagnosis.',
                'body' => '<p>Each application is scoped around the information available on the vessel or at the facility and the way operators receive and respond to alerts.</p>',
                'sections' => [
                    'capabilities' => [
                        'title' => 'AI Applications',
                    ],
                    'cta' => [
                        'title' => 'Scope an AI Solution',
                        'text' => 'Discuss CCTV coverage, energy monitoring, or automated fault diagnosis tailored to your vessel or facility.',
                    ],
                ],
                'meta_title' => 'AI Solutions for Marine & Industrial Operations | HMX Marine',
                'meta_description' => 'In-house AI applications for CCTV-based fire, smoke & PPE monitoring, energy efficiency monitoring, and automated electrical & automation fault diagnosis.',
            ],
            [
                'slug' => 'products',
                'route_path' => '/products',
                'nav_label' => 'Products',
                'eyebrow' => 'Marine & Industrial Equipment',
                'title' => 'Marine Products & Spares',
                'lead' => 'Marine-certified PLCs, HMIs, switchgear, calibrated transmitters, UPS systems, and AI vision cameras ready for vessel delivery.',
                'body' => null,
                'sections' => [
                    'catalog' => [
                        'title' => 'Product Catalog',
                    ],
                ],
                'meta_title' => 'Marine Products & Spare Parts | HMX Marine',
                'meta_description' => 'Browse marine PLC modules, HMIs, switchgear, sensors, UPS units, and safety monitoring cameras from HMX Marine.',
            ],
            [
                'slug' => 'blog',
                'route_path' => '/blog',
                'nav_label' => 'Blog',
                'eyebrow' => 'Technical Notes & Updates',
                'title' => 'Engineering & AI Insights',
                'lead' => 'Field notes, technical updates, and insights on marine and industrial automation, instrumentation, electrical engineering, and AI monitoring.',
                'body' => null,
                'sections' => [
                    'list' => [
                        'title' => 'Latest Articles',
                    ],
                ],
                'meta_title' => 'Blog & Technical Insights | HMX Marine',
                'meta_description' => 'Technical notes and insights on marine and industrial electrical engineering, automation, instrumentation, and AI solutions.',
            ],
            [
                'slug' => 'contact',
                'route_path' => '/contact',
                'nav_label' => 'Contact',
                'eyebrow' => 'Global Offices & Technical Desk',
                'title' => 'Contact & Office Addresses',
                'lead' => 'Reach our offices in Dubai (UAE), Chennai (India), or Colombo (Sri Lanka), or send an inquiry with your project, vessel, or spare parts requirements.',
                'body' => null,
                'sections' => [
                    'form' => [
                        'title' => 'Send an Inquiry / RFQ',
                    ],
                    'offices' => [
                        'title' => 'Office Addresses',
                    ],
                ],
                'meta_title' => 'Contact & Office Addresses | HMX Marine',
                'meta_description' => 'Contact HMX Marine in Dubai (UAE), Chennai (India), and Colombo (Sri Lanka). Phone: +971 56 817 7357, info@hmxmarine.com.',
            ],
        ];

        foreach ($pages as $i => $page) {
            Page::updateOrCreate(['slug' => $page['slug']], $page + [
                'robots_index' => true,
                'is_published' => true,
                'sort_order' => $i + 1,
            ]);
        }
    }
}
