<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CapsulSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'id'          => 43,
                'title'       => 'BAM-15 50mg',
                'category_id' => 2,
                'price'       => 120,
                'quantity'    => 50,
                'image'       => 'uploads/products/BAM15-cap-50mg.png',
            ],
            [
                'id'          => 44,
                'title'       => 'BPC-157-500mcg',
                'category_id' => 2,
                'price'       => 70,
                'quantity'    => 50,
                'image'       => 'uploads/products/BPC-157-500mcg.png',
            ],
            [
                'id'          => 45,
                'title'       => 'BPC-157+TB500',
                'category_id' => 2,
                'price'       => 200,
                'quantity'    => 40,
                'image'       => 'uploads/products/BPC-157+TB500.png',
            ],
            [
                'id'          => 46,
                'title'       => 'Dihexa-10mg',
                'category_id' => 2,
                'price'       => 80,
                'quantity'    => 10,
                'image'       => 'uploads/products/Dihexa-10mg.png',
            ],
            [
                'id'          => 47,
                'title'       => 'KPV-500MCG',
                'category_id' => 2,
                'price'       => 90,
                'quantity'    => 10,
                'image'       => 'uploads/products/KPV-500MCG.png',
            ],
            [
                'id'          => 48,
                'title'       => 'SLUPP-332',
                'category_id' => 2,
                'price'       => 60,
                'quantity'    => 70,
                'image'       => 'uploads/products/SLUPP-332-MCG.png',
            ],
            [
                'id'          => 49,
                'title'       => 'TB500',
                'category_id' => 2,
                'price'       => 120,
                'quantity'    => 50,
                'image'       => 'uploads/products/TB500-500mcg.png',
            ],
        ];

        foreach ($products as $productData) {
            // Check if product exists, if not, create it
            if (! Product::where('title', $productData['title'])->exists()) {
                $product = Product::create([
                    'title'       => $productData['title'],
                    'category_id' => $productData['category_id'],
                    'price'       => $productData['price'],
                    'quantity'    => $productData['quantity'],
                    'description' => null,
                    'image'       => $productData['image'] ?? null,
                ]);

                echo "Product '{$product->title}' and its doses inserted successfully.\n";
            } else {
                echo "Product '{$productData['title']}' already exists.\n";
            }
        }
    }
}
