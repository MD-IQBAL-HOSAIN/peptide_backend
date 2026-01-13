<?php
namespace Database\Seeders;

use App\Models\Dose;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'id'          => 1,
                'title'       => 'Semaglutide',
                'category_id' => 1,
                'price'       => 220,
                'quantity'    => 10,
                'image'       => 'uploads/products/Semaglutide-20mg.png',
                'doses'       => [
                    ['mg' => 10, 'price' => 220, 'image' => 'uploads/products/1765128892-semaglutidejpg.jpg'],
                    ['mg' => 20, 'price' => 400, 'image' => 'uploads/products/Semaglutide-20mg.png'],
                ],
            ],
            [
                'id'          => 2,
                'title'       => 'Tirzepatide',
                'category_id' => 1,
                'price'       => 210,
                'quantity'    => 15,
                'image'       => 'uploads/products/Tirzepatide-20mg.png',
                'doses'       => [
                    ['mg' => 10, 'price' => 210, 'image' => 'uploads/products/Tirzepatide.png'],
                    ['mg' => 20, 'price' => 350, 'image' => 'uploads/products/Tirzepatide-20mg.png'],
                ],
            ],
            [
                'id'          => 3,
                'title'       => 'Retatrutide',
                'category_id' => 1,
                'price'       => 170,
                'quantity'    => 12,
                'image'       => 'uploads/products/Retatrutide-20mg.png',
                'doses'       => [
                    ['mg' => 10, 'price' => 170, 'image' => 'uploads/products/Retatrutide.png'],
                    ['mg' => 20, 'price' => 325, 'image' => 'uploads/products/Retatrutide-20mg.png'],
                ],
            ],
            [
                'id'          => 4,
                'title'       => 'BPC-157',
                'category_id' => 1,
                'price'       => 56,
                'quantity'    => 20,
                'image'       => 'uploads/products/BPC-157-10mg.png',
                'doses'       => [
                    ['mg' => 5, 'price' => 56, 'image' => 'uploads/products/BPC-157.png'],
                    ['mg' => 10, 'price' => 98, 'image' => 'uploads/products/BPC-157-10mg.png'],
                ],
            ],
            [
                'id'          => 5,
                'title'       => 'TB-500',
                'category_id' => 1,
                'price'       => 75,
                'quantity'    => 18,
                'image'       => 'uploads/products/TB-500.png',
                'doses'       => [
                    ['mg' => 5, 'price' => 75, 'image' => 'uploads/products/TB-500.png'],
                    ['mg' => 10, 'price' => 125, 'image' => 'uploads/products/TB-500-10mg.png'],
                ],
            ],
            [
                'id'          => 6,
                'title'       => 'CJC-1295',
                'category_id' => 1,
                'price'       => 75,
                'quantity'    => 25,
                'image'       => 'uploads/products/CJC-1295.png',
                'doses'       => [
                    ['mg' => 5, 'price' => 75, 'image' => 'uploads/products/CJC-1295.png'],
                ],
            ],
            [
                'id'          => 7,
                'title'       => 'Ipamorelin',
                'category_id' => 1,
                'price'       => 58,
                'quantity'    => 30,
                'image'       => 'uploads/products/Ipamorelin.png',
                'doses'       => [
                    ['mg' => 5, 'price' => 58, 'image' => 'uploads/products/Ipamorelin.png'],
                    ['mg' => 10, 'price' => 87, 'image' => 'uploads/products/Ipamorelin-10.png'],
                ],
            ],
            [
                'id'          => 8,
                'title'       => 'GHK-Cu',
                'category_id' => 1,
                'price'       => 95,
                'quantity'    => 10,
                'image'       => 'uploads/products/GHK-Cu-100mg.png',
                'doses'       => [
                    ['mg' => 100, 'price' => 95, 'image' => 'uploads/products/GHK-Cu-100mg.png'],
                ],
            ],
            [
                'id'          => 9,
                'title'       => 'Melanotan II',
                'category_id' => 1,
                'price'       => 56,
                'quantity'    => 12,
                'image'       => 'uploads/products/Melanotan-II.png',
                'doses'       => [
                    ['mg' => 10, 'price' => 56, 'image' => 'uploads/products/Melanotan-II.png'],
                ],
            ],
            [
                'id'          => 10,
                'title'       => 'AOD-9604',
                'category_id' => 1,
                'price'       => 75,
                'quantity'    => 22,
                'image'       => 'uploads/products/AOD-9604-10mg.png',
                'doses'       => [
                    ['mg' => 10, 'price' => 75, 'image' => 'uploads/products/AOD-9604-10mg.png'],
                ],
            ],
            [
                'id'          => 11,
                'title'       => 'Tesamorelin',
                'category_id' => 1,
                'price'       => 90,
                'quantity'    => 20,
                'image'       => 'uploads/products/Tesamorelin-10mg.png',
                'doses'       => [
                    ['mg' => 10, 'price' => 90, 'image' => 'uploads/products/Tesamorelin-10mg.png'],
                    ['mg' => 20, 'price' => 170, 'image' => 'uploads/products/Tesamorelin-20mg.png'],
                ],
            ],
            [
                'id'          => 12,
                'title'       => 'IGF-1 LR3',
                'category_id' => 1,
                'price'       => 65,
                'quantity'    => 15,
                'image'       => 'uploads/products/IGF-1-LR3.png',
                'doses'       => [
                    ['mg' => 1, 'price' => 65, 'image' => 'uploads/products/IGF-1-LR3.png'],
                ],
            ],
            [
                'id'          => 13,
                'title'       => 'Sermorelin',
                'category_id' => 1,
                'price'       => 90,
                'quantity'    => 18,
                'image'       => 'uploads/products/Sermorelin-10mg.png',
                'doses'       => [
                    ['mg' => 10, 'price' => 90, 'image' => 'uploads/products/Sermorelin-10mg.png'],
                ],
            ],
            [
                'id'          => 14,
                'title'       => 'Thymosin Alpha-1',
                'category_id' => 1,
                'price'       => 60,
                'quantity'    => 14,
                'image'       => 'uploads/products/Thymosin-Alpha-1.png',
                'doses'       => [
                    ['mg' => 5, 'price' => 60, 'image' => 'uploads/products/Thymosin-Alpha-1.png'],
                ],
            ],
            [
                'id'          => 15,
                'title'       => 'MOTS-c',
                'category_id' => 1,
                'price'       => 112,
                'quantity'    => 16,
                'image'       => 'uploads/products/MOTS-c.png',
                'doses'       => [
                    ['mg' => 10, 'price' => 112, 'image' => 'uploads/products/MOTS-c.png'],
                    ['mg' => 20, 'price' => 205, 'image' => 'uploads/products/MOTS-c-20mg.png'],
                    ['mg' => 40, 'price' => 350, 'image' => 'uploads/products/MOTS-c-40mg.png'],
                ],
            ],
            [
                'id'          => 16,
                'title'       => 'Epitalon',
                'category_id' => 1,
                'price'       => 72,
                'quantity'    => 13,
                'image'       => 'uploads/products/Epitalon.png',
                'doses'       => [
                    ['mg' => 10, 'price' => 72, 'image' => 'uploads/products/Epitalon.png'],
                    ['mg' => 50, 'price' => 250, 'image' => 'uploads/products/Epitalon-50mg.png'],
                ],
            ],
            [
                'id'          => 17,
                'title'       => 'PT-141',
                'category_id' => 1,
                'price'       => 43,
                'quantity'    => 25,
                'image'       => 'uploads/products/PT-141.png',
                'doses'       => [
                    ['mg' => 10, 'price' => 43, 'image' => 'uploads/products/PT-141.png'],
                ],
            ],
            [
                'id'          => 18,
                'title'       => 'HCG',
                'category_id' => 1,
                'price'       => 75,
                'quantity'    => 20,
                'image'       => 'uploads/products/HCG-5000IU.png',
                'doses'       => [
                    ['mg' => 5000, 'price' => 75, 'image' => 'uploads/products/HCG-5000IU.png'],
                ],
            ],
            [
                'id'          => 19,
                'title'       => 'Cerebrolysin',
                'category_id' => 1,
                'price'       => 200,
                'quantity'    => 10,
                'image'       => 'uploads/products/Cerebrolysin-60mg.png',
                'doses'       => [
                    ['mg' => 60, 'price' => 200, 'image' => 'uploads/products/Cerebrolysin-60mg.png'],
                ],
            ],
            [
                'id'          => 20,
                'title'       => 'Follistatin-344',
                'category_id' => 1,
                'price'       => 115,
                'quantity'    => 18,
                'image'       => 'uploads/products/Follistatin-344.png',
                'doses'       => [
                    ['mg' => 1, 'price' => 115, 'image' => 'uploads/products/Follistatin-344.png'],
                ],
            ],
            [
                'id'          => 21,
                'title'       => 'PE22-28',
                'category_id' => 1,
                'price'       => 60,
                'quantity'    => 22,
                'image'       => 'uploads/products/PE22-28.png',
                'doses'       => [
                    ['mg' => 10, 'price' => 60, 'image' => 'uploads/products/PE22-28.png'],
                ],
            ],
            [
                'id'          => 22,
                'title'       => 'SS-31',
                'category_id' => 1,
                'price'       => 235,
                'quantity'    => 9,
                'image'       => 'uploads/products/SS-31-50mg.png',
                'doses'       => [
                    ['mg' => 50, 'price' => 235, 'image' => 'uploads/products/SS-31-50mg.png'],
                ],
            ],
            [
                'id'          => 23,
                'title'       => 'NAD+',
                'category_id' => 1,
                'price'       => 80,
                'quantity'    => 17,
                'image'       => 'uploads/products/NAD+-100mg.png',
                'doses'       => [
                    ['mg' => 100, 'price' => 80, 'image' => 'uploads/products/NAD+-100mg.png'],
                    ['mg' => 500, 'price' => 225, 'image' => 'uploads/products/NAD+-500mg.png'],
                    ['mg' => 1000, 'price' => 380, 'image' => 'uploads/products/NAD+-1000mg.png'],
                ],
            ],
            [
                'id'          => 24,
                'title'       => 'Cagrilintide',
                'category_id' => 1,
                'price'       => 155,
                'quantity'    => 10,
                'image'       => 'uploads/products/Cagrilintide-10mg.png',
                'doses'       => [
                    ['mg' => 10, 'price' => 155, 'image' => 'uploads/products/Cagrilintide-10mg.png'],
                ],
            ],
            [
                'id'          => 25,
                'title'       => '5-Amino-1MQ',
                'category_id' => 1,
                'price'       => 235,
                'quantity'    => 12,
                'image'       => 'uploads/products/5-Amino-1MQ-50mg.png',
                'doses'       => [
                    ['mg' => 50, 'price' => 235, 'image' => 'uploads/products/5-Amino-1MQ-50mg.png'],
                ],
            ],
            [
                'id'          => 26,
                'title'       => 'Tesofensine',
                'category_id' => 1,
                'price'       => 150,
                'quantity'    => 14,
                'image'       => 'uploads/products/Tesofensine.png',
                'doses'       => [
                    ['mg' => 10, 'price' => 150, 'image' => 'uploads/products/Tesofensine.png'],
                ],
            ],
            [
                'id'          => 27,
                'title'       => 'GHRP-2',
                'category_id' => 1,
                'price'       => 45,
                'quantity'    => 28,
                'image'       => 'uploads/products/GHRP-2-10mg.png',
                'doses'       => [
                    ['mg' => 10, 'price' => 45, 'image' => 'uploads/products/GHRP-2-10mg.png'],
                ],
            ],
            [
                'id'          => 28,
                'title'       => 'Hexarelin',
                'category_id' => 1,
                'price'       => 80,
                'quantity'    => 20,
                'image'       => 'uploads/products/Hexarelin-10mg.png',
                'doses'       => [
                    ['mg' => 10, 'price' => 80, 'image' => 'uploads/products/Hexarelin-10mg.png'],
                ],
            ],
            [
                'id'          => 29,
                'title'       => 'MK-677',
                'category_id' => 1,
                'price'       => 60,
                'quantity'    => 30,
                'image'       => 'uploads/products/MK-677-10mg.png',
                'doses'       => [
                    ['mg' => 10, 'price' => 60, 'image' => 'uploads/products/MK-677-10mg.png'],
                ],
            ],
            [
                'id'          => 30,
                'title'       => 'SLU-PP-332',
                'category_id' => 1,
                'price'       => 60,
                'quantity'    => 25,
                'image'       => 'uploads/products/SLU-PP-332.png',
                'doses'       => [
                    ['mg' => 5, 'price' => 60, 'image' => 'uploads/products/SLU-PP-332.png'],
                ],
            ],
            [
                'id'          => 31,
                'title'       => 'KPV',
                'category_id' => 1,
                'price'       => 40,
                'quantity'    => 30,
                'image'       => 'uploads/products/KPV.png',
                'doses'       => [
                    ['mg' => 5, 'price' => 40, 'image' => 'uploads/products/KPV.png'],
                ],
            ],
            [
                'id'          => 32,
                'title'       => 'LL-37',
                'category_id' => 1,
                'price'       => 98,
                'quantity'    => 22,
                'image'       => 'uploads/products/LL-37.png',
                'doses'       => [
                    ['mg' => 5, 'price' => 98, 'image' => 'uploads/products/LL-37.png'],
                ],
            ],
            [
                'id'          => 33,
                'title'       => 'Melanotan I',
                'category_id' => 1,
                'price'       => 52,
                'quantity'    => 25,
                'image'       => 'uploads/products/Melanotan-I.png',
                'doses'       => [
                    ['mg' => 10, 'price' => 52, 'image' => 'uploads/products/Melanotan-I.png'],
                ],
            ],
            [
                'id'          => 34,
                'title'       => 'Semax',
                'category_id' => 1,
                'price'       => 52,
                'quantity'    => 22,
                'image'       => 'uploads/products/Semax-10mg.png',
                'doses'       => [
                    ['mg' => 10, 'price' => 52, 'image' => 'uploads/products/Semax-10mg.png'],
                ],
            ],
            [
                'id'          => 35,
                'title'       => 'Selank',
                'category_id' => 1,
                'price'       => 48,
                'quantity'    => 30,
                'image'       => 'uploads/products/Selank-10mg.png',
                'doses'       => [
                    ['mg' => 10, 'price' => 48, 'image' => 'uploads/products/Selank-10mg.png'],
                ],
            ],
            [
                'id'          => 36,
                'title'       => 'Pinealon',
                'category_id' => 1,
                'price'       => 55,
                'quantity'    => 12,
                'image'       => 'uploads/products/Pinealon.png',
                'doses'       => [
                    ['mg' => 10, 'price' => 55, 'image' => 'uploads/products/Pinealon.png'],
                ],
            ],
            [
                'id'          => 37,
                'title'       => 'Kisspeptin-10',
                'category_id' => 1,
                'price'       => 40,
                'quantity'    => 20,
                'image'       => 'uploads/products/Kisspeptin-10.png',
                'doses'       => [
                    ['mg' => 10, 'price' => 40, 'image' => 'uploads/products/Kisspeptin-10.png'],
                ],
            ],
            [
                'id'          => 38,
                'title'       => 'Oxytocin',
                'category_id' => 1,
                'price'       => 175,
                'quantity'    => 10,
                'image'       => 'uploads/products/Oxytocin.png',
                'doses'       => [
                    ['mg' => 10, 'price' => 175, 'image' => 'uploads/products/Oxytocin.png'],
                ],
            ],
            [
                'id'          => 39,
                'title'       => 'Cardiogen',
                'category_id' => 1,
                'price'       => 55,
                'quantity'    => 20,
                'image'       => 'uploads/products/Cardiogen-20mg.png',
                'doses'       => [
                    ['mg' => 20, 'price' => 55, 'image' => 'uploads/products/Cardiogen-20mg.png'],
                ],
            ],
            [
                'id'          => 40,
                'title'       => 'Glow',
                'category_id' => 1,
                'price'       => 240,
                'quantity'    => 15,
                'image'       => 'uploads/products/Glow.png',
                'doses'       => [
                    ['mg' => 10, 'price' => 240, 'image' => 'uploads/products/Glow.png'],
                ],
            ],
            [
                'id'          => 41,
                'title'       => 'IGF-1 DES',
                'category_id' => 1,
                'price'       => 260,
                'quantity'    => 10,
                'image'       => 'uploads/products/IGF-1-DES.png',
                'doses'       => [
                    ['mg' => 1, 'price' => 260, 'image' => 'uploads/products/IGF-1-DES.png'],
                ],
            ],
            [
                'id'          => 42,
                'title'       => 'Klow',
                'category_id' => 1,
                'price'       => 320,
                'quantity'    => 5,
                'image'       => 'uploads/products/Klow.png',
                'doses'       => [
                    ['mg' => 80, 'price' => 320, 'image' => 'uploads/products/Klow-80mg.png'],
                ],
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

                // Insert doses for the product
                foreach ($productData['doses'] as $doseData) {
                    Dose::create([
                        'product_id' => $product->id,
                        'mg'         => $doseData['mg'],
                        'price'      => $doseData['price'],
                        'image'      => $doseData['image'] ?? null,
                    ]);
                }

                echo "Product '{$productData['title']}' and its doses inserted successfully.\n";
            } else {
                echo "Product '{$productData['title']}' already exists.\n";
            }
        }
    }
}

