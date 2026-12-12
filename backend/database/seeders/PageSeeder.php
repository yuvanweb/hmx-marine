<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'slug' => 'home',
                'route_path' => '/',
                'nav_label' => 'Home',
                'eyebrow' => 'Humaex Shipping Services LLC',
                'title' => 'Marine Electrical, Vessel Inspection & Ship Supply for UAE and Global Ports',
                'lead' => 'Shipboard electrical and automation repairs, Pre-AMSA and Pre-USCG inspection readiness, and spare parts & ship stores delivered to the vessel — run by marine engineers from a 24/7 port desk.',
                'sections' => [
                    'hero' => [
                        'primary_cta' => 'Request an Engineer',
                        'secondary_cta' => 'Send Requisition',
                    ],
                    'urgent' => [
                        'title' => '24/7 Urgent Port Call',
                        'text' => 'Vessel alongside or at anchor with a fault before sailing or inspection? Call or WhatsApp the port desk with the vessel name, port and ETA.',
                    ],
                    'divisions' => ['title' => 'Three divisions. One point of contact onboard.'],
                    'workflow' => ['title' => 'Execution methodology'],
                    'compliance' => ['title' => 'Inspection & regulatory frameworks we prepare vessels for'],
                    'featured' => ['title' => 'Frequently requested systems'],
                    'quick_rfq' => [
                        'title' => 'Quick RFQ',
                        'text' => 'Vessel name, port of call and what you need — the port desk replies with a ticket ID.',
                    ],
                ],
                'meta_title' => 'HMX Marine | Marine Electrical, Vessel Inspection & Ship Supply UAE',
                'meta_description' => 'Marine electrical & automation repairs, Pre-AMSA / Pre-USCG inspection readiness and marine spare parts & ship stores for UAE and global ports. 24/7 port desk.',
            ],
            [
                'slug' => 'about',
                'route_path' => '/about',
                'nav_label' => 'About',
                'eyebrow' => 'About HMX Marine',
                'title' => 'About HMX Marine',
                'lead' => 'Humaex Shipping Services LLC is a UAE marine services company providing electrical & automation engineering, vessel inspection & survey, and marine supply to ship owners, managers and superintendents.',
                'sections' => [
                    'objective' => [
                        'title' => 'Objective',
                        'text' => 'To keep vessels operational, compliant and on schedule by resolving electrical, automation and machinery faults during the port stay and supplying the parts and stores the vessel needs.',
                    ],
                    'vision' => [
                        'title' => 'Vision',
                        'text' => 'To be the marine engineering partner superintendents call first in UAE and global ports for onboard technical support and inspection readiness.',
                    ],
                    'mission' => [
                        'title' => 'Mission',
                        'text' => 'To attend vessels promptly, diagnose accurately, repair to class and port state requirements, test before handover, and report clearly to the owner and Chief Engineer.',
                    ],
                    'leadership' => [
                        'title' => 'Chief Engineers & Master Mariners',
                        'text' => 'HMX Marine’s technical work is led by seagoing professionals — Chief Engineers and Master Mariners — who have run engine rooms and bridges themselves and understand what a port state inspector checks.',
                        'roles' => [
                            ['role' => 'Chief Engineers', 'focus' => 'Machinery, electrical and automation diagnostics; repair planning and supervision.'],
                            ['role' => 'Master Mariners', 'focus' => 'Navigation, safety and ISM readiness; Pre-AMSA / Pre-USCG inspections.'],
                            ['role' => 'Electro-Technical Engineers', 'focus' => 'Switchboards, VAMS, fire detection, ICCP / MGPS and instrumentation calibration.'],
                        ],
                    ],
                    'quality' => [
                        'title' => 'Quality Assurance',
                        'items' => [
                            'Every job follows the Assessment → Planning → Repairing → Testing sequence.',
                            'Systems are function-tested and results recorded before handover.',
                            'Written service and inspection reports issued to the owner / superintendent.',
                            'Work planned against applicable SOLAS, MARPOL, ISM and port state requirements.',
                        ],
                    ],
                    'gallery' => ['title' => 'Onboard & facility'],
                ],
                'meta_title' => 'About HMX Marine | Humaex Shipping Services LLC',
                'meta_description' => 'Humaex Shipping Services LLC (HMX Marine) — UAE marine engineering led by Chief Engineers and Master Mariners. Objective, vision, mission and quality assurance.',
            ],
            [
                'slug' => 'electrical-automation',
                'route_path' => '/electrical-automation',
                'nav_label' => 'Electrical & Automation',
                'eyebrow' => 'Division 01',
                'title' => 'Marine Electrical & Automation',
                'lead' => 'Troubleshooting, testing, calibration and retrofit for vessels in service — and electrical & automation design, supply, installation and commissioning for newbuild projects.',
                'sections' => [
                    'in_service' => [
                        'title' => 'Vessels in Service',
                        'text' => 'Wheel house, engine room and cargo control room systems — from main and emergency switchboards to VAMS, ODME, ICCP and MGPS — attended during the port stay.',
                    ],
                    'newbuild' => [
                        'title' => 'Newbuild Projects',
                        'audience' => 'For shipyards, vessel owners and naval architects',
                        'text' => 'Design, supply, installation and commissioning of the vessel’s electrical and automation systems, planned with the shipyard and OEMs through sea trials and handover.',
                        'brief_title' => 'Let’s scope your next newbuild.',
                        'brief_text' => 'We can develop the electrical and automation scope, identify shipyard and OEM interfaces, and plan the work through sea trials and handover.',
                        'brief_items' => [
                            'Vessel particulars',
                            'General arrangement',
                            'Owner’s technical specification',
                            'Class and flag',
                            'Planned delivery date',
                        ],
                        'cta' => 'Scope a Newbuild',
                        'brochure_label' => 'Download Shipbuilding Brochure (PDF)',
                    ],
                    'request' => ['label' => 'Request Engineer'],
                ],
                'meta_title' => 'Marine Electrical & Automation | Retrofit & Newbuild | HMX Marine',
                'meta_description' => 'Switchboard testing & retrofit, VAMS, ODME (MEPC 108), ICCP, MGPS for vessels in service, plus newbuild electrical & automation design to commissioning.',
            ],
            [
                'slug' => 'vessel-inspection',
                'route_path' => '/vessel-inspection',
                'nav_label' => 'Vessel Inspection',
                'eyebrow' => 'Division 02',
                'title' => 'Vessel Inspection & Survey',
                'lead' => 'Pre-AMSA and Pre-USCG preparation, safety and ISM survey inspection reports, and individual machinery troubleshooting — so deficiencies are closed before the port state inspector boards.',
                'sections' => [
                    'services' => ['title' => 'Inspection & survey services'],
                    'checklist' => [
                        'title' => 'Pre-inspection checklist',
                        'text' => 'Download the HMX Marine pre-inspection checklist to review common deficiency areas with your crew before arrival.',
                    ],
                    'booking' => [
                        'title' => 'Book an urgent survey',
                        'text' => 'Give us the vessel name, IMO number, port and ETA. We confirm attendance and inspector availability.',
                    ],
                ],
                'meta_title' => 'Pre-AMSA & Pre-USCG Inspection, ISM Survey | HMX Marine',
                'meta_description' => 'Pre-AMSA and Pre-USCG preparation assistance, safety & ISM survey inspection reports and machinery troubleshooting reports for vessels in UAE and global ports.',
            ],
            [
                'slug' => 'spare-parts-stores',
                'route_path' => '/spare-parts-stores',
                'nav_label' => 'Spare Parts & Stores',
                'eyebrow' => 'Division 03',
                'title' => 'Marine Spare Parts & Ship Stores',
                'lead' => 'Engine, electrical, navigation and safety spares with provisions, bonded, deck, engine and cabin stores — delivered just in time to the vessel with customs clearance handled.',
                'sections' => [
                    'catalog' => ['title' => 'Supply catalog'],
                    'delivery' => [
                        'title' => 'Worldwide just-in-time port delivery',
                        'text' => 'Supply timed to the vessel’s ETA, with customs clearance arranged for delivery alongside or at anchorage.',
                    ],
                ],
                'meta_title' => 'Marine Spare Parts & Ship Stores Supply | HMX Marine',
                'meta_description' => 'Marine engine, electrical, navigation and safety spares, provisions and bonded stores — just-in-time delivery and customs clearance for UAE and worldwide ports.',
            ],
            [
                'slug' => 'contact',
                'route_path' => '/contact',
                'nav_label' => 'Contact',
                'eyebrow' => '24/7 Port Desk',
                'title' => 'Contact & 24/7 Port Desk',
                'lead' => 'Send an RFQ with vessel and port details, attach your requisition, or reach the port desk directly on phone or WhatsApp.',
                'sections' => [
                    'form' => ['title' => 'Maritime RFQ'],
                    'coverage' => [
                        'title' => 'Port coverage',
                        'items' => [
                            ['label' => 'UAE ports', 'text' => 'Engineer attendance and supply delivery.'],
                            ['label' => 'Worldwide ports', 'text' => 'Just-in-time spare parts and stores delivery with customs clearance.'],
                        ],
                    ],
                ],
                'meta_title' => 'Contact HMX Marine | 24/7 Port Desk & RFQ',
                'meta_description' => 'Contact HMX Marine’s 24/7 port desk: +971-56 81 77 357, Info@hmxmarine.com. Send an RFQ with vessel name, IMO number, port of call and ETA.',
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
