<?php

namespace Database\Seeders;

use App\Models\Tax;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaxSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $data = [
            [
                'id' => 1,
                'tax' => 10, // 10 mean 10%
            ],
        ];

        foreach ($data as $item) {
            if (Tax::where('id', $item['id'])->exists()) {
                echo "ID {$item['id']} Tax already exists. Skipping...\n"; // Newline Added
            } else {
                Tax::create($item);
                echo "ID {$item['id']}Tax inserted successfully.\n"; // Newline Added
            }
        }
    }
}
