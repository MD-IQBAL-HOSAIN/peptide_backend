<?php
namespace Database\Seeders;

use App\Models\ResearchTypeProduct;
use Illuminate\Database\Seeder;

class ResearchTypeProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'product_id' => 1,
            ],
            [
                'product_id' => 2,
            ],
            [
                'product_id' => 3,
            ],
            [
                'product_id' => 4,
            ],
            [
                'product_id' => 5,
            ],
        ];

        foreach ($data as $item) {
            if (ResearchTypeProduct::where('product_id', $item['product_id'])->exists()) {
                echo "Product ID {$item['product_id']} already exists. Skipping...\n";
            } else {
                ResearchTypeProduct::create($item);
                echo "Product ID {$item['product_id']} inserted successfully.\n";
            }
        }
    }
}
