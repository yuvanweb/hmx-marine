<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Seeds the catalog with HMX Marine's supply lines. Individual maker / part-number
 * items are added by the client through the CMS — none are invented here.
 */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            'engine' => ['Engine Parts', 'Spares for main engines, auxiliary engines and generators.', [
                ['Main Engine Spare Parts', 'Spares for main propulsion engines supplied against maker part numbers.', 'Engine maker, model, serial no., part no. / drawing ref.', true],
                ['Auxiliary Engine Spare Parts', 'Spares for auxiliary engines supplied against maker part numbers.', 'Engine maker, model, serial no., part no. / drawing ref.', false],
                ['Generator Spare Parts', 'Spares for shipboard generators and alternators.', 'Generator maker, model, rating, part no.', false],
            ]],
            'electrical' => ['Electrical Parts', 'Batteries, breakers and marine cables for shipboard electrical systems.', [
                ['Marine Batteries', 'Batteries for emergency, starting and equipment supply.', 'Type, voltage, capacity (Ah), dimensions, application', true],
                ['Circuit Breakers', 'Breakers for main and emergency switchboards and distribution panels.', 'Maker, model, frame / rated current, poles, trip unit', false],
                ['Marine Cables', 'Marine-grade power, control and signal cables.', 'Cable type, cores × size, length, application', false],
            ]],
            'navigation' => ['Navigation Equipment', 'Bridge navigation equipment and spares.', [
                ['Radar Units & Spares', 'Radar units and spares for bridge navigation.', 'Maker, model, band (X / S), part no.', true],
                ['GPS Receivers', 'GPS receivers and antennas.', 'Maker, model, interface requirements', false],
                ['AIS Transponders', 'AIS transponders and spares.', 'Maker, model, class, part no.', false],
            ]],
            'safety' => ['Safety, FFE & LFA', 'Life-saving appliances, fire-fighting equipment and PPE.', [
                ['Life Rafts', 'Life rafts supplied to the vessel.', 'Capacity (persons), launching type, flag requirements', true],
                ['Personal Protective Equipment (PPE)', 'PPE for deck and engine crew.', 'Item, size breakdown, quantity', false],
                ['Fire-Fighting & Life-Saving Equipment', 'FFE and LFA items supplied against requisition.', 'Item, specification, approval requirements, quantity', false],
            ]],
            'ship-stores' => ['Ship Stores', 'Provisions, bonded, deck, engine and cabin stores.', [
                ['Provisions', 'Fresh, frozen and dry provisions delivered to the vessel.', 'Requisition list, crew count, delivery date', true],
                ['Bonded Stores', 'Bonded stores supplied under customs control.', 'Requisition list, port, ETA', false],
                ['Deck & Engine Stores', 'Consumables for deck and engine departments.', 'Requisition list (IMPA codes where available)', false],
                ['Cabin Stores', 'Cabin and hotel consumables.', 'Requisition list, quantities', false],
            ]],
        ];

        $c = 0;
        foreach ($catalog as $slug => [$name, $description, $items]) {
            $category = ProductCategory::updateOrCreate(['slug' => $slug], [
                'name' => $name, 'description' => $description, 'sort_order' => ++$c,
            ]);

            foreach ($items as $i => [$itemName, $summary, $requestWith, $featured]) {
                Product::updateOrCreate(['slug' => Str::slug($itemName)], [
                    'product_category_id' => $category->id,
                    'name' => $itemName,
                    'summary' => $summary,
                    'specs' => [
                        ['label' => 'Category', 'value' => $name],
                        ['label' => 'Quote requires', 'value' => $requestWith],
                        ['label' => 'Delivery', 'value' => 'Just-in-time to vessel — UAE & worldwide ports'],
                        ['label' => 'Customs', 'value' => 'Clearance handled by HMX Marine'],
                    ],
                    'unit' => 'lot',
                    'is_featured' => $featured,
                    'is_active' => true,
                    'sort_order' => $i + 1,
                    'meta_title' => Str::limit($itemName.' — Marine Supply | HMX Marine', 70, ''),
                    'meta_description' => Str::limit($summary.' Request a quote from HMX Marine for delivery to UAE and global ports.', 165),
                ]);
            }
        }
    }
}
