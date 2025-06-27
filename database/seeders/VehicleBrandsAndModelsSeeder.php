<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\VehicleBrand;
use App\Models\VehicleModel;

class VehicleBrandsAndModelsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed vehicle brands
        $brands = [
            'Toyota', 'Honda', 'Ford', 'Chevrolet', 'BMW',
        ];

        foreach ($brands as $brand) {
            $brandModel = VehicleBrand::create([
                'name' => $brand,
            ]);

            // Seed models for each brand
            $models = [];

            switch ($brand) {
                case 'Toyota':
                    $models = ['Camry', 'Corolla', 'Highlander'];
                    break;
                case 'Honda':
                    $models = ['Civic', 'Accord', 'CR-V'];
                    break;
                case 'Ford':
                    $models = ['Focus', 'Escape', 'Mustang'];
                    break;
                case 'Chevrolet':
                    $models = ['Malibu', 'Cruze', 'Equinox'];
                    break;
                case 'BMW':
                    $models = ['320i', 'X5', 'M3'];
                    break;
            }

            // Create models for the current brand
            foreach ($models as $model) {
                VehicleModel::create([
                    'brand_id' => $brandModel->id,
                    'name' => $model,
                ]);
            }
        }
    }
}
