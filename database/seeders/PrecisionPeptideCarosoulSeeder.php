<?php
namespace Database\Seeders;

use App\Models\PrecisionPeptide;
use Illuminate\Database\Seeder;

class PrecisionPeptideCarosoulSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'image' => 'uploads/products/Semaglutide-20-mg.png',
            ],
            [
                'image' => 'uploads/products/Tirzepatide-20-mg.png',
            ],
            [
                'image' => 'uploads/products/Retatrutide-20mg.png',
            ],
            [
                'image' => 'uploads/products/BPC-157-10mg.png',
            ],
        ];

        foreach ($data as $item) {
            if (PrecisionPeptide::where('image', $item['image'])->exists()) {
                echo "ID {$item['image']} Carosoul Image already exists. Skipping...\n";
            } else {
                PrecisionPeptide::create($item);
                echo "ID {$item['image']}Carosoul Image inserted successfully.\n";
            }
        }
    }
}
