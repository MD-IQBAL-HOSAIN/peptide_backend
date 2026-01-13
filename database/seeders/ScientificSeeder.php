<?php

namespace Database\Seeders;

use App\Models\Scientific;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ScientificSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $data = [
            [
                'id' => 1,
               'reference' => 'Patel et al., "Peptide Applications in Regenerative Medicine," Nature Biotech Journal, 2024.'
            ],
            [
                'id' => 2,
               'reference' => 'Li & Morgan, "Therapeutic Insights from BPC-157 Studies," Journal of Peptide Research, 2023.'
            ],
            [
                'id' => 3,
               'reference' => 'Torres et al., "GHK-Cu in Wound Healing Models," Clinical Peptide Science, 2022.'
            ],
            [
                'id' => 4,
               'reference' => 'Torres et al., "GHK-Cu in Wound Healing Models," Clinical Peptide Science, 2022.'
            ],
            [
                'id' => 5,
               'reference' => 'Torres et al., "GHK-Cu in Wound Healing Models," Clinical Peptide Science, 2022.'
            ],
        ];

        foreach ($data as $item) {
            if (Scientific::where('id', $item['id'])->exists()) {
                echo "ID {$item['id']} already exists. Skipping...\n";
            } else {
                Scientific::create($item);
                echo "ID {$item['id']} inserted successfully.\n";
            }
        }
    }
}
