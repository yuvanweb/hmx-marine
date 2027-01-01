<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Media;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing catalog products, categories, and their hero media cleanly
        $existingProductIds = Product::query()->pluck('id');
        if ($existingProductIds->isNotEmpty()) {
            Media::query()
                ->where('mediable_type', Product::class)
                ->whereIn('mediable_id', $existingProductIds)
                ->delete();
        }
        Product::query()->delete();
        ProductCategory::query()->delete();

        $categories = [
            [
                'slug' => 'engine-automation-controls',
                'name' => 'Engine Automation & Bridge Controls',
                'description' => 'Propulsion electronic control units, valve opening indicators, I/O modules, and remote valve control systems.',
                'sort_order' => 1,
                'products' => [
                    [
                        'slug' => 'tsuruga-tme-45a-valve-indicator',
                        'name' => 'Tsuruga TME-45A Valve Opening Indicator',
                        'manufacturer' => 'Tsuruga Electric',
                        'part_number' => 'TME-45A',
                        'unit' => 'pcs',
                        'summary' => 'Precision digital/LED valve opening and tank level indicator for marine automation consoles and cargo control rooms.',
                        'is_featured' => true,
                        'specs' => [
                            'Input Signal' => '4–20 mA DC / Potentiometer',
                            'Display' => 'High-visibility LED bar & numeric scale',
                            'Mounting' => 'Panel flush mount (DIN)',
                            'Application' => 'Cargo & ballast valve position indication',
                        ],
                    ],
                    [
                        'slug' => 'volvo-yanmar-engine-control-units',
                        'name' => 'Volvo Penta & Yanmar Engine Control Units',
                        'manufacturer' => 'Volvo Penta / Yanmar / Uzushio',
                        'part_number' => 'MCU / ECSU-AM1',
                        'unit' => 'pcs',
                        'summary' => 'Marine propulsion electronic control units (MCU, ECSU-AM1), Uzushio BEMAC AMS PCBs, Terasaki PCBs, and HI-PRES Korea RCC-1-HD panels.',
                        'is_featured' => true,
                        'specs' => [
                            'Supported Units' => 'Volvo Penta MCU, Yanmar ECSU-AM1',
                            'PCB & Modules' => 'Uzushio BEMAC AMS, Terasaki, RCC-1-HD',
                            'Supply Voltage' => '24V DC marine nominal',
                            'Condition' => 'Tested OEM & replacement spares',
                        ],
                    ],
                    [
                        'slug' => 'wartsila-iom-20-ccm-30-modules',
                        'name' => 'Wärtsilä IOM-20 & CCM-30 Automation Modules',
                        'manufacturer' => 'Wärtsilä',
                        'part_number' => 'IOM-20 / CCM-30',
                        'unit' => 'pcs',
                        'summary' => 'Engine-mounted input/output (IOM-20) and cylinder control (CCM-30) modules for Wärtsilä medium-speed marine diesel engines.',
                        'is_featured' => false,
                        'specs' => [
                            'Module Types' => 'IOM-20 Input/Output, CCM-30 Cylinder Control',
                            'Protection' => 'Engine-room vibration & heat rated',
                            'Bus Interface' => 'CAN / redundant engine control bus',
                            'Availability' => 'Ready stock & tested exchange units',
                        ],
                    ],
                    [
                        'slug' => 'damcos-danfoss-remote-valve-control',
                        'name' => 'Damcos & Danfoss Remote Valve Control System',
                        'manufacturer' => 'Damcos / Danfoss',
                        'part_number' => 'RVCS-SERIES',
                        'unit' => 'set',
                        'summary' => 'Electro-hydraulic remote valve actuators, Danfoss pressure/solenoid valves, pressure transmitters, and EC-MOP operator panels.',
                        'is_featured' => false,
                        'specs' => [
                            'Components' => 'Actuators, solenoid blocks, EC-MOP panels',
                            'Brands' => 'Damcos, Danfoss OEM & equivalent',
                            'Control Type' => 'Electro-hydraulic & pneumatic',
                            'Media' => 'Ballast, bilge, fuel & cargo manifolds',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'fire-alarm-safety-monitoring',
                'name' => 'Fire Alarm & Intrinsically Safe Monitoring',
                'description' => 'Marine-approved addressable fire/flame detectors, calibration test kits, and ATEX/IECEx hazardous-zone cameras.',
                'sort_order' => 2,
                'products' => [
                    [
                        'slug' => 'marine-fire-flame-detectors',
                        'name' => 'Marine Addressable Fire & Flame Detectors',
                        'manufacturer' => 'Consilium / Tyco / Autronica / Apollo',
                        'part_number' => 'SALWICO-800 / XP95',
                        'unit' => 'pcs',
                        'summary' => 'Class-approved optical smoke, heat, UV/IR flame detectors, and IP-rated manual call points for engine rooms and accommodation.',
                        'is_featured' => true,
                        'specs' => [
                            'Brands' => 'Consilium, Tyco, Autronica, Apollo',
                            'Sensor Types' => 'Optical smoke, rate-of-rise heat, UV/IR flame',
                            'Ingress Rating' => 'Up to IP67 (deck & engine room)',
                            'Approval' => 'MED / CCS / IACS marine certified',
                        ],
                    ],
                    [
                        'slug' => 'detector-test-calibration-kit',
                        'name' => 'Detector Test & Calibration Kit (Solo Testifire)',
                        'manufacturer' => 'Solo / Sense-Ware',
                        'part_number' => 'TESTIFIRE-1001 / T-229',
                        'unit' => 'kit',
                        'summary' => 'Multi-stimulus smoke/heat detector tester (Solo Testifire 1001), telescopic access poles (330/461/823), and Sense-Ware T-229/4P UV/IR test lamps.',
                        'is_featured' => false,
                        'specs' => [
                            'Test Stimuli' => 'Smoke, heat & CO multi-stimulus',
                            'Reach' => 'Fiberglass telescopic poles up to 9 m',
                            'Flame Tester' => 'Sense-Ware T-229/4P UV/IR source',
                            'Portability' => 'Battery-powered shipboard kit',
                        ],
                    ],
                    [
                        'slug' => 'intrinsically-safe-marine-cameras',
                        'name' => 'Intrinsically Safe & Explosion-Proof Cameras',
                        'manufacturer' => 'Tripropulsion Safety',
                        'part_number' => 'EX-CAM-ATEX',
                        'unit' => 'pcs',
                        'summary' => 'ATEX/IECEx certified handheld inspection cameras, stainless-steel Ex CCTV cameras, and industrial thermal imaging cameras for hazardous zones.',
                        'is_featured' => false,
                        'specs' => [
                            'Certification' => 'ATEX / IECEx Zone 1 & Zone 2',
                            'Variants' => 'Handheld Ex, Fixed CCTV, Thermal',
                            'Housing' => '316L stainless steel / ruggedized body',
                            'Application' => 'Tanker decks, pump rooms, engine inspection',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'navigation-compasses-meters',
                'name' => 'Navigation Compasses & Flow Meters',
                'description' => 'Class-A projection and table magnetic compasses, bearing repeaters, fuel oil flow meters, and switchboard instruments.',
                'sort_order' => 3,
                'products' => [
                    [
                        'slug' => 'cgf-165-projection-compass',
                        'name' => 'CGF-165 Projection Magnetic Compass',
                        'manufacturer' => 'Marine Navigation',
                        'part_number' => 'CGF-165',
                        'unit' => 'set',
                        'summary' => 'Class-A reflection/projection magnetic compass with 165 mm card diameter, optical periscope tube, and 24V DC dimmer illumination.',
                        'is_featured' => true,
                        'specs' => [
                            'Dial Diameter' => '165 mm (1° graduation)',
                            'Pointing Error' => '≤ 0.5° (CCS Class-A)',
                            'Illumination' => '24V DC / AC 220V with dimmer',
                            'Temp Range' => '-30°C to +60°C',
                        ],
                    ],
                    [
                        'slug' => 'cpt-130b-table-compass-repeater',
                        'name' => 'CPT-130B Table Magnetic Compass & Bearing Repeater',
                        'manufacturer' => 'Marine Navigation',
                        'part_number' => 'CPT-130B',
                        'unit' => 'set',
                        'summary' => 'Compact table-mounted magnetic compass for bridge consoles and lifeboats, paired with synchronized bearing repeater compasses.',
                        'is_featured' => false,
                        'specs' => [
                            'Card Diameter' => '130 mm liquid-damped',
                            'Mounting' => 'Table / console gimbal mount',
                            'Accessories' => 'Azimuth circle & bearing repeater',
                            'Illumination' => '24V DC adjustable',
                        ],
                    ],
                    [
                        'slug' => 'karl-marine-fuel-flow-meter',
                        'name' => 'KARL Marine Fuel Flow Meter & Switchboard Meters',
                        'manufacturer' => 'KARL Austria',
                        'part_number' => 'KARL-FM-SERIES',
                        'unit' => 'pcs',
                        'summary' => 'Original Austrian KARL marine fuel oil flow meters alongside switchboard ammeters, frequency meters, and insulation monitors.',
                        'is_featured' => false,
                        'specs' => [
                            'Origin' => 'Original, Austria',
                            'Media' => 'HFO, MDO, MGO marine fuels',
                            'Panel Meters' => 'Ammeter, frequency, insulation',
                            'Output' => 'Pulse / 4–20 mA remote readout',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'separators-purifiers-exchangers',
                'name' => 'Separators, Purifiers & Heat Exchangers',
                'description' => 'Centrifugal fuel/lube/bilge purifiers, hydrophore units, plate heat exchanger spares, and filtration elements.',
                'sort_order' => 4,
                'products' => [
                    [
                        'slug' => 'marine-purifiers-separators',
                        'name' => 'Marine Fuel, Lube Oil & Bilge Water Purifiers',
                        'manufacturer' => 'Alfa Laval / Mitsubishi / Tripropulsion',
                        'part_number' => 'KYDH304SD-23 / MOPX-S-P',
                        'unit' => 'unit',
                        'summary' => 'Disc-stack centrifugal separators and full spare-part kits for fuel oil, lube oil, bilge water, and fresh water purification.',
                        'is_featured' => true,
                        'specs' => [
                            'Models' => 'S, P, OSD, OSE, MOPX, FOPX, LOPX, MFPX',
                            'Applications' => 'HFO, MDO, Lube Oil, Bilge & Fresh Water',
                            'Drive' => 'Gear / belt high-speed bowl assembly',
                            'Spares' => 'Bowl discs, seals, gravity discs, gear pumps',
                        ],
                    ],
                    [
                        'slug' => 'gydy-oil-supply-hydrophores',
                        'name' => 'GYDY Oil Supply Unit & Marine Hydrophores',
                        'manufacturer' => 'Tripropulsion Systems',
                        'part_number' => 'GYDY-0.6 / YLG-ZYG',
                        'unit' => 'unit',
                        'summary' => 'Automatic GYDY-0.6/2.0 engine-oil-supplier units, CB455-91 & ZYG fresh/sea water hydrophores, LQ coolers, and compressed air dryers.',
                        'is_featured' => false,
                        'specs' => [
                            'Oil Unit' => 'GYDY-0.6 / GYDY-2.0 automatic',
                            'Hydrophores' => 'YLG CB455-91 & ZYG pressure sets',
                            'Dryer & Cooler' => 'Compressed air dryer & LQ marine cooler',
                            'Power' => '380V / 440V 50/60Hz marine',
                        ],
                    ],
                    [
                        'slug' => 'plate-heat-exchanger-fwg-spares',
                        'name' => 'Plate Heat Exchanger & FWG Spares',
                        'manufacturer' => 'Alfa Laval / APV / SONDEX / JOWA',
                        'part_number' => 'JWSP-26-C80-100',
                        'unit' => 'set',
                        'summary' => 'Titanium, SS316, and SS304 heat exchanger plates & gaskets, JWSP-26-C80/100 fresh water generator spares, and Bollfilter/Moatti filter elements.',
                        'is_featured' => false,
                        'specs' => [
                            'Plate Materials' => 'Titanium (Ti), SS316, SS304',
                            'OEM Fit' => 'Alfa Laval, APV, SONDEX, JWSP-26',
                            'Filtration' => 'Bollfilter, Moatti, JOWA filter media',
                            'Gaskets' => 'NBR, EPDM, Viton clip-on & glued',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'compressors-boilers-spares',
                'name' => 'Compressors, Boilers & Bearings',
                'description' => 'Starting air and refrigeration compressors, marine auxiliary boiler/burner spares, and industrial bearings/couplings.',
                'sort_order' => 5,
                'products' => [
                    [
                        'slug' => 'marine-compressors-spares',
                        'name' => 'Marine Air & Refrigeration Compressors & Spares',
                        'manufacturer' => 'Tanabe / JP Sauer / Hatlapa / Sperre / Bitzer / Sabroe',
                        'part_number' => 'COMP-OEM-SPARES',
                        'unit' => 'set',
                        'summary' => 'Starting air, high-pressure, nitrogen, and HVAC refrigeration compressors plus OEM/replacement valves, piston rings, liners, and shaft seals.',
                        'is_featured' => false,
                        'specs' => [
                            'Air Brands' => 'Tanabe, JP Sauer, Hatlapa, Sperre, Atlas Copco',
                            'Refrig Brands' => 'Bitzer, Bock, Carrier, Copeland, Sabroe, York',
                            'Pressure Class' => '30 bar starting air & high-pressure N2',
                            'Availability' => 'Genuine & OEM-grade overhaul kits',
                        ],
                    ],
                    [
                        'slug' => 'marine-boiler-burner-spares',
                        'name' => 'Marine Auxiliary Boiler & Burner Spares',
                        'manufacturer' => 'Saacke / Alfa Laval Aalborg / Miura / Sunflame',
                        'part_number' => 'SKV-AALBORG-SPARES',
                        'unit' => 'set',
                        'summary' => 'Rotary-cup burner nozzles, flame scanners, ignition transformers, solenoid valves, and level controls for marine steam and thermal oil boilers.',
                        'is_featured' => false,
                        'specs' => [
                            'Boiler Brands' => 'Aalborg Mission, Saacke SKV/SKVJ, Miura, Sunflame',
                            'Burner Spares' => 'Weishaupt, Oilon, Volcano, Osaka',
                            'Components' => 'Nozzles, electrodes, UV/IR flame sensors',
                            'Condition' => 'Original OEM & certified spares',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'marine-pumps-valves',
                'name' => 'Marine Pumps & Ship Valves',
                'description' => 'Centrifugal, screw, and gear marine pumps alongside DIN/JIS shipboard valves and strainers.',
                'sort_order' => 6,
                'products' => [
                    [
                        'slug' => 'marine-centrifugal-screw-pumps',
                        'name' => 'Marine Centrifugal & Screw Pumps',
                        'manufacturer' => 'Naniwa / Shinko / Taiko / Desmi / IMO / Grundfos',
                        'part_number' => 'PUMP-MARINE-SERIES',
                        'unit' => 'unit',
                        'summary' => 'Sea water cooling, fuel oil transfer, lube oil, bilge, sanitary, and emergency fire pumps with mechanical seals, impellers, and rotors.',
                        'is_featured' => true,
                        'specs' => [
                            'Pump Types' => 'Cooling, Fuel Transfer, Lube, Bilge, Sanitary, Fire',
                            'Brands' => 'Naniwa, Shinko, Taiko, Desmi, IMO, Grundfos',
                            'Spares' => 'Mechanical seals, rotors, wear rings, shafts',
                            'Construction' => 'Bronze, cast iron & stainless steel',
                        ],
                    ],
                    [
                        'slug' => 'marine-ship-valves-strainers',
                        'name' => 'Marine Ship Valves & Strainers',
                        'manufacturer' => 'DIN / JIS Marine',
                        'part_number' => 'VALVE-DN50-PN16',
                        'unit' => 'pcs',
                        'summary' => 'Flanged cast-steel, bronze, and ductile-iron gate, ball, globe, butterfly, non-return, angle, sea-water, and control valves plus Y-strainers.',
                        'is_featured' => false,
                        'specs' => [
                            'Standards' => 'JIS F7300 / DIN EN / ANSI flanged',
                            'Types' => 'Gate, Ball, Globe, Butterfly, SDNR, Control',
                            'Pressure Rating' => 'PN10 / PN16 / 5K / 10K / 16K',
                            'Body Material' => 'Cast steel, bronze, GGG40 ductile iron',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'diesel-engine-spares',
                'name' => 'Main & Auxiliary Diesel Engine Spares',
                'description' => 'IACS-approved main and auxiliary engine spares for Daihatsu, Yanmar, MAN B&W, and Wärtsilä propulsion and gensets.',
                'sort_order' => 7,
                'products' => [
                    [
                        'slug' => 'daihatsu-yanmar-engine-spares',
                        'name' => 'Daihatsu & Yanmar Diesel Engine Spare Parts',
                        'manufacturer' => 'Daihatsu / Yanmar',
                        'part_number' => 'DC17-DK28 / N18-EY26',
                        'unit' => 'set',
                        'summary' => 'IACS-approved fuel injection pumps, nozzles, cylinder heads, valves, rocker arms, and overhaul kits for Daihatsu and Yanmar auxiliary/main engines.',
                        'is_featured' => true,
                        'specs' => [
                            'Daihatsu Models' => 'DC17, DE18, DK20, DK20E, DK26, DK28',
                            'Yanmar Models' => 'N18, N21, N330, EY18, EY22, EY26',
                            'Certification' => 'IACS class-approved key components',
                            'Scope' => 'Fuel equipment, valvetrain, pistons & rings',
                        ],
                    ],
                    [
                        'slug' => 'man-bw-wartsila-engine-spares',
                        'name' => 'MAN B&W & Wärtsilä Diesel Engine Spare Parts',
                        'manufacturer' => 'MAN B&W / Wärtsilä',
                        'part_number' => 'L16-24-L32-40 / L20',
                        'unit' => 'set',
                        'summary' => 'IACS-certified camshafts, main/crankpin bearings, fuel plungers, and top-overhaul components for MAN B&W and Wärtsilä engines.',
                        'is_featured' => false,
                        'specs' => [
                            'MAN B&W Types' => 'L16/24, L21/31, L20/30, L27/38, L28/32, L32/40',
                            'Wärtsilä Types' => 'L20 & medium-speed auxiliary series',
                            'Certification' => 'IACS classification documentation',
                            'Components' => 'Camshafts, bearings, fuel pumps, injectors',
                        ],
                    ],
                    [
                        'slug' => 'marine-engine-crankshaft-valves',
                        'name' => 'Marine Crankshafts, Exhaust Valves, Heads & Liners',
                        'manufacturer' => 'OEM Forged / Cast',
                        'part_number' => 'ENG-CRANK-VALVE-LINER',
                        'unit' => 'pcs',
                        'summary' => 'Precision-machined forged crankshafts, high-temperature exhaust valves, cast-iron cylinder heads, and wear-resistant cylinder liners.',
                        'is_featured' => false,
                        'specs' => [
                            'Crankshafts' => 'Forged alloy steel, balanced & NDT tested',
                            'Exhaust Valves' => 'Nimonic / heat-resistant alloy stems & seats',
                            'Cylinder Liners' => 'Honed plateau finish, wear-resistant cast iron',
                            'Cylinder Heads' => 'Pressure-tested with precision valve seats',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'hull-protection-deck-machinery',
                'name' => 'Hull Protection & Deck Machinery',
                'description' => 'ICCP hull cathodic protection, MGPS anti-fouling systems, and heavy-duty marine deck machinery.',
                'sort_order' => 8,
                'products' => [
                    [
                        'slug' => 'iccp-cathodic-protection',
                        'name' => 'ICCP Impressed Current Cathodic Protection',
                        'manufacturer' => 'Tripropulsion Marine',
                        'part_number' => 'ICCP-RECTIFIER-ANODE',
                        'unit' => 'system',
                        'summary' => 'Complete hull corrosion protection system with digital ICCP rectifier cabinet, zinc/aluminium hull anodes, and reference electrodes.',
                        'is_featured' => true,
                        'specs' => [
                            'System Scope' => 'Rectifier cabinet, hull anodes, reference cells',
                            'Protection' => 'Continuous submerged hull corrosion control',
                            'Benefits' => 'Extends dry-dock intervals & hull life',
                            'Spares' => 'Replacement anodes & reference electrodes',
                        ],
                    ],
                    [
                        'slug' => 'mgps-marine-growth-prevention',
                        'name' => 'MGPS Marine Growth Prevention System',
                        'manufacturer' => 'Tripropulsion Marine',
                        'part_number' => 'MGPS-CU-ELECTROLYSIS',
                        'unit' => 'system',
                        'summary' => 'Seawater pipework anti-fouling system featuring automated control panel, electrolysis chamber, and copper/aluminium anodes.',
                        'is_featured' => false,
                        'specs' => [
                            'Anode Material' => 'Copper & aluminium / ferrous anodes',
                            'Installation' => 'Sea chest & seawater cooling pipework',
                            'Control' => 'PLC-monitored current dosing panel',
                            'Benefit' => 'Prevents barnacle & marine biofouling',
                        ],
                    ],
                    [
                        'slug' => 'marine-deck-machinery',
                        'name' => 'Marine Deck Machinery (Winches, Cranes, Anchors)',
                        'manufacturer' => 'Marine Deck Equipment',
                        'part_number' => 'DECK-WINCH-CRANE',
                        'unit' => 'unit',
                        'summary' => 'Hydraulic and electric mooring winches, towing winches, capstans, anchor windlasses, hydraulic deck & cargo cranes, shark jaws, tow pins, fairleads, and anchors.',
                        'is_featured' => false,
                        'specs' => [
                            'Winches & Windlass' => 'Mooring, towing winches, capstans, windlasses',
                            'Cranes' => 'Hydraulic deck & marine cargo cranes',
                            'AHTS & Mooring' => 'Shark jaws, tow pins, fairleads, anchors',
                            'Controls' => 'Bridge & local joystick control consoles',
                        ],
                    ],
                ],
            ],
        ];

        $productOrder = 1;
        foreach ($categories as $catData) {
            $products = $catData['products'];
            unset($catData['products']);

            $category = ProductCategory::create($catData);

            foreach ($products as $prodData) {
                $slug = $prodData['slug'];
                $rawSpecs = $prodData['specs'] ?? [];
                if (! array_is_list($rawSpecs)) {
                    $prodData['specs'] = collect($rawSpecs)->map(fn ($value, $label) => [
                        'label' => (string) $label,
                        'value' => (string) $value,
                    ])->values()->all();
                }

                $product = Product::create(array_merge($prodData, [
                    'product_category_id' => $category->id,
                    'is_active' => true,
                    'sort_order' => $productOrder++,
                    'meta_title' => $prodData['name'],
                    'meta_description' => $prodData['summary'],
                ]));

                $relPath = "media/products/{$slug}.webp";
                if (Storage::disk('public')->exists($relPath)) {
                    $fullPath = Storage::disk('public')->path($relPath);
                    $size = @filesize($fullPath) ?: 0;
                    $dims = @getimagesize($fullPath);
                    $product->media()->create([
                        'collection' => 'hero',
                        'kind' => 'image',
                        'disk' => 'public',
                        'path' => $relPath,
                        'variants' => [],
                        'original_name' => "{$slug}.webp",
                        'mime_type' => 'image/webp',
                        'size_bytes' => $size,
                        'width' => $dims ? (int) $dims[0] : 800,
                        'height' => $dims ? (int) $dims[1] : 500,
                        'alt' => $prodData['name'],
                        'sort_order' => 1,
                    ]);
                }
            }
        }
    }
}
