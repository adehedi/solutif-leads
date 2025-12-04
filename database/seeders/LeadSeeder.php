<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lead;
use App\Models\LeadPhone;
use App\Models\User;
use App\Models\Province;
use App\Models\Product;

class LeadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $provinces = Province::with('regencies.districts.villages')->get();
        $products = Product::all();

        if ($users->isEmpty() || $provinces->isEmpty() || $products->isEmpty()) {
            $this->command->warn('Please run RoleSeeder, UserSeeder, ProvinceSeeder, and ProductSeeder first!');
            return;
        }

        $sampleLeads = [
            [
                'lead_name' => 'Lead KPR Pak Budi',
                'lead_description' => 'Tertarik KPR rumah subsidi untuk keluarga',
                'customer_name' => 'Budi Santoso',
                'customer_address' => 'Jl. Merdeka No. 123',
                'status' => 'new',
                'phones' => ['081234567890', '021-12345678'],
            ],
            [
                'lead_name' => 'Lead Apartemen Bu Siti',
                'lead_description' => 'Mencari apartemen untuk investasi',
                'customer_name' => 'Siti Nurhaliza',
                'customer_address' => 'Jl. Sudirman No. 456',
                'status' => 'contacted',
                'phones' => ['082345678901'],
            ],
            [
                'lead_name' => 'Lead Ruko Pak Ahmad',
                'lead_description' => 'Butuh ruko untuk usaha kuliner',
                'customer_name' => 'Ahmad Dahlan',
                'customer_address' => 'Jl. Asia Afrika No. 789',
                'status' => 'in_progress',
                'phones' => ['083456789012', '022-87654321'],
            ],
            [
                'lead_name' => 'Lead Renovasi Bu Dewi',
                'lead_description' => 'Ingin renovasi rumah lama',
                'customer_name' => 'Dewi Lestari',
                'customer_address' => 'Jl. Pemuda No. 321',
                'status' => 'converted',
                'phones' => ['084567890123'],
            ],
            [
                'lead_name' => 'Lead KPR Pak Joko',
                'lead_description' => 'Mencari rumah di daerah Jakarta',
                'customer_name' => 'Joko Widodo',
                'customer_address' => 'Jl. Gatot Subroto No. 654',
                'status' => 'closed',
                'phones' => ['085678901234'],
            ],
        ];

        foreach ($sampleLeads as $index => $leadData) {
            // Rotate between users
            $user = $users[$index % $users->count()];
            
            // Get random province with full hierarchy
            $province = $provinces->random();
            $regency = $province->regencies->isNotEmpty() ? $province->regencies->random() : null;
            $district = $regency && $regency->districts->isNotEmpty() ? $regency->districts->random() : null;
            $village = $district && $district->villages->isNotEmpty() ? $district->villages->random() : null;
            
            // Get random product
            $product = $products->random();

            $lead = Lead::create([
                'user_id' => $user->id,
                'lead_name' => $leadData['lead_name'],
                'lead_description' => $leadData['lead_description'],
                'customer_name' => $leadData['customer_name'],
                'customer_address' => $leadData['customer_address'],
                'province_id' => $province->id,
                'regency_id' => $regency?->id,
                'district_id' => $district?->id,
                'village_id' => $village?->id,
                'postal_code' => '12' . rand(100, 999),
                'product_id' => $product->id,
                'status' => $leadData['status'],
            ]);

            // Add phone numbers
            foreach ($leadData['phones'] as $phone) {
                LeadPhone::create([
                    'lead_id' => $lead->id,
                    'phone_number' => $phone,
                ]);
            }
        }

        $this->command->info('Sample leads created successfully!');
    }
}
