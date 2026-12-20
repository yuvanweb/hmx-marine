<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Office;
use Illuminate\Database\Seeder;

class OfficeSeeder extends Seeder
{
    public function run(): void
    {
        Office::query()->delete();

        $offices = [
            [
                'slug' => 'dubai-head-office',
                'name' => 'Head Office : Dubai, United Arab Emirates',
                'entity_name' => 'Humaex Shipping Services LLC',
                'city' => 'Dubai',
                'country' => 'United Arab Emirates',
                'address' => "Al Serkal Building, M Floor, Al Qiyadah\nNear Al Qiyadah Metro,\nDubai, UAE",
                'is_head_office' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'chennai-india',
                'name' => 'Chennai, India',
                'entity_name' => 'HMX Marine Services',
                'city' => 'Chennai',
                'country' => 'India',
                'address' => "2D/4, Sadagoppan Enclave\nKannappan Street, Chrompet Road\nNanmangalam, Chennai – 600117\nTamil Nadu, India",
                'is_head_office' => false,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'colombo-sri-lanka',
                'name' => 'Colombo, Sri Lanka',
                'entity_name' => 'Zendex Technologies Private Limited',
                'city' => 'Colombo',
                'country' => 'Sri Lanka',
                'address' => "257/1, Jayanatha Mallimarachi Mawathe\nColombo 14, Sri Lanka",
                'is_head_office' => false,
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($offices as $office) {
            Office::create($office);
        }
    }
}

