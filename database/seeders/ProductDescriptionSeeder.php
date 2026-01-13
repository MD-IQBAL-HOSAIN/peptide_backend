<?php
namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductDescription;
use Illuminate\Database\Seeder;

class ProductDescriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = Product::all();
        $message  = ''; // Initialize an empty string to hold the messages

        foreach ($products as $product) {
            // Insert 3 descriptions for each product
            $descriptions = [
                [
                    'title'       => 'Description',
                    'description' => null,
                ],
                [
                    'title'       => 'Additional information',
                    'description' => null,
                ],
                [
                    'title'       => 'Certificate of Analysis',
                    'description' => null,
                ],
            ];

            // Loop through each description and insert it
            foreach ($descriptions as $description) {
                // Check if the description already exists for the product, if yes, skip inserting
                if (ProductDescription::where('product_id', $product->id)->where('title', $description['title'])->exists()) {
                    $message .= "ProductDescription for product_id {$product->id} and title '{$description['title']}' already exists...\n";
                } else {
                    // Insert the new product description
                    ProductDescription::create([
                        'product_id'  => $product->id,
                        'title'       => $description['title'],
                        'description' => $description['description'],
                    ]);
                    $message .= "ProductDescription for product_id {$product->id} and title '{$description['title']}' inserted successfully !!\n";
                }
            }
        }
        echo $message;
    }
}
