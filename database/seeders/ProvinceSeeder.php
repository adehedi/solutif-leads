<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Province;
use App\Models\Regency;
use App\Models\District;
use App\Models\Village;

class ProvinceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sample provinces (DKI Jakarta, Jawa Barat, Jawa Tengah)
        $provinces = [
            ['code' => '31', 'name' => 'DKI Jakarta'],
            ['code' => '32', 'name' => 'Jawa Barat'],
            ['code' => '33', 'name' => 'Jawa Tengah'],
        ];

        foreach ($provinces as $provinceData) {
            $province = Province::firstOrCreate(
                ['code' => $provinceData['code']],
                ['name' => $provinceData['name']]
            );

            // Add sample regencies for each province
            if ($province->code === '31') {
                // DKI Jakarta
                $regencies = [
                    ['code' => '3171', 'name' => 'Jakarta Pusat'],
                    ['code' => '3172', 'name' => 'Jakarta Utara'],
                    ['code' => '3173', 'name' => 'Jakarta Barat'],
                ];
            } elseif ($province->code === '32') {
                // Jawa Barat
                $regencies = [
                    ['code' => '3273', 'name' => 'Bandung'],
                    ['code' => '3204', 'name' => 'Kabupaten Bandung'],
                    ['code' => '3275', 'name' => 'Bekasi'],
                ];
            } else {
                // Jawa Tengah
                $regencies = [
                    ['code' => '3374', 'name' => 'Semarang'],
                    ['code' => '3371', 'name' => 'Surakarta'],
                    ['code' => '3326', 'name' => 'Kabupaten Semarang'],
                ];
            }

            foreach ($regencies as $regencyData) {
                $regency = Regency::firstOrCreate(
                    ['code' => $regencyData['code']],
                    [
                        'province_id' => $province->id,
                        'name' => $regencyData['name']
                    ]
                );

                // Add sample districts for first regency of each province
                if ($regency->code === '3171') {
                    // Jakarta Pusat
                    $districts = [
                        ['code' => '317101', 'name' => 'Gambir'],
                        ['code' => '317102', 'name' => 'Tanah Abang'],
                    ];
                } elseif ($regency->code === '3273') {
                    // Bandung
                    $districts = [
                        ['code' => '327301', 'name' => 'Bandung Wetan'],
                        ['code' => '327302', 'name' => 'Sumur Bandung'],
                    ];
                } elseif ($regency->code === '3374') {
                    // Semarang
                    $districts = [
                        ['code' => '337401', 'name' => 'Semarang Tengah'],
                        ['code' => '337402', 'name' => 'Semarang Utara'],
                    ];
                } else {
                    continue;
                }

                foreach ($districts as $districtData) {
                    $district = District::firstOrCreate(
                        ['code' => $districtData['code']],
                        [
                            'regency_id' => $regency->id,
                            'name' => $districtData['name']
                        ]
                    );

                    // Add sample villages for first district
                    if ($district->code === '317101') {
                        // Gambir
                        $villages = [
                            ['code' => '31710101', 'name' => 'Gambir'],
                            ['code' => '31710102', 'name' => 'Cideng'],
                        ];
                    } elseif ($district->code === '327301') {
                        // Bandung Wetan
                        $villages = [
                            ['code' => '32730101', 'name' => 'Citarum'],
                            ['code' => '32730102', 'name' => 'Tamansari'],
                        ];
                    } elseif ($district->code === '337401') {
                        // Semarang Tengah
                        $villages = [
                            ['code' => '33740101', 'name' => 'Pekunden'],
                            ['code' => '33740102', 'name' => 'Kauman'],
                        ];
                    } else {
                        continue;
                    }

                    foreach ($villages as $villageData) {
                        Village::firstOrCreate(
                            ['code' => $villageData['code']],
                            [
                                'district_id' => $district->id,
                                'name' => $villageData['name']
                            ]
                        );
                    }
                }
            }
        }
    }
}
