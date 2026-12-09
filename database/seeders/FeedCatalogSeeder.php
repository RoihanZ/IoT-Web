<?php

namespace Database\Seeders;

use App\Models\FeedCatalog;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FeedCatalogSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $catalog = [

            [
                'brand_name'      => 'Hi-Pro-Vite 781-1',
                'product_code'    => 'HPV-781-1',
                'type'            => 'floating',
                'pellet_size'     => '1.0 - 2.0 mm',
                'protein_content' => 32,
                'price_per_kg'    => 14500,
                'current_stock'   => 500,
            ],
            [
                'brand_name'      => 'Hi-Pro-Vite 781-2',
                'product_code'    => 'HPV-781-2',
                'type'            => 'floating',
                'pellet_size'     => '2.0 - 3.0 mm',
                'protein_content' => 32,
                'price_per_kg'    => 14200,
                'current_stock'   => 750,
            ],
            [
                'brand_name'      => 'Hi-Pro-Vite 781-3',
                'product_code'    => 'HPV-781-3',
                'type'            => 'floating',
                'pellet_size'     => '3.0 - 4.0 mm',
                'protein_content' => 31,
                'price_per_kg'    => 14000,
                'current_stock'   => 1000,
            ],
            [
                'brand_name'      => 'Hi-Pro-Vite 782',
                'product_code'    => 'HPV-782',
                'type'            => 'floating',
                'pellet_size'     => '2.0 - 3.0 mm',
                'protein_content' => 30,
                'price_per_kg'    => 13500,
                'current_stock'   => 400,
            ],
            [
                'brand_name'      => 'Sinta LP-3',
                'product_code'    => 'SNT-LP3',
                'type'            => 'sinking',
                'pellet_size'     => '3.0 mm',
                'protein_content' => 28,
                'price_per_kg'    => 12500,
                'current_stock'   => 300,
            ],
            [
                'brand_name'      => 'CP Prima 788-3',
                'product_code'    => 'CPP-788-3',
                'type'            => 'sinking',
                'pellet_size'     => '3.0 mm',
                'protein_content' => 28,
                'price_per_kg'    => 12800,
                'current_stock'   => 250,
            ],
            [
                'brand_name'      => 'Prima Feed PF-1000',
                'product_code'    => 'PF-1000',
                'type'            => 'floating',
                'pellet_size'     => '1.3 - 1.7 mm',
                'protein_content' => 40,
                'price_per_kg'    => 22000,
                'current_stock'   => 150,
            ],
        ];

        $owners = [2, 4];

        foreach ($catalog as $index => $item) {

            FeedCatalog::create([
                'owner_id'        => $owners[$index % count($owners)],
                'brand_name'      => $item['brand_name'],
                'product_code'    => $item['product_code'],
                'type'            => $item['type'],
                'pellet_size'     => $item['pellet_size'],
                'protein_content' => $item['protein_content'],
                'price_per_kg'    => $item['price_per_kg'],
                'current_stock'   => $item['current_stock'],
            ]);
        }
    }
}
