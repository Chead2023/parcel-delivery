<?php

namespace Database\Seeders;

use App\Models\ParcelType;
use App\Models\PricingRule;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate([
            'email' => 'admin@example.com',
        ], [
            'name' => 'Admin User',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::updateOrCreate([
            'email' => 'driver@example.com',
        ], [
            'name' => 'Driver User',
            'password' => Hash::make('password'),
            'role' => 'driver',
        ]);

        User::updateOrCreate([
            'email' => 'seller@example.com',
        ], [
            'name' => 'Seller User',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        $parcelTypes = [
            ['name' => 'Phone', 'description' => 'Mobile phones and small electronics'],
            ['name' => 'Laptop', 'description' => 'Laptops and medium electronics'],
            ['name' => 'Documents', 'description' => 'Letters, files, and business documents'],
            ['name' => 'Clothes', 'description' => 'Clothing and soft packages'],
            ['name' => 'Other', 'description' => 'General parcels'],
        ];

        foreach ($parcelTypes as $parcelType) {
            ParcelType::updateOrCreate([
                'name' => $parcelType['name'],
            ], [
                'description' => $parcelType['description'],
                'is_active' => true,
            ]);
        }

        $pricingRules = [
            'Phone' => ['base_price' => 5000, 'price_per_kg' => 1500, 'price_per_km' => 800],
            'Laptop' => ['base_price' => 8000, 'price_per_kg' => 2000, 'price_per_km' => 1000],
            'Documents' => ['base_price' => 3000, 'price_per_kg' => 500, 'price_per_km' => 500],
            'Clothes' => ['base_price' => 4000, 'price_per_kg' => 1000, 'price_per_km' => 600],
            'Other' => ['base_price' => 6000, 'price_per_kg' => 1500, 'price_per_km' => 900],
        ];

        foreach ($pricingRules as $parcelTypeName => $pricingRule) {
            $parcelType = ParcelType::where('name', $parcelTypeName)->first();

            PricingRule::updateOrCreate([
                'parcel_type_id' => $parcelType->id,
            ], [
                'base_price' => $pricingRule['base_price'],
                'price_per_kg' => $pricingRule['price_per_kg'],
                'price_per_km' => $pricingRule['price_per_km'],
                'currency' => 'TZS',
                'is_active' => true,
            ]);
        }
    }
}
