<?php
namespace Database\Seeders;

use App\Models\ScientificInsight;
use Illuminate\Database\Seeder;

class ScientificInsightSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'title'    => 'Peer-Reviewed Data',
                'subtitle' => 'References are selected from verified medical and biochemical journals with rigorous peer review processes.'
            ],
            [
                'title'    => 'Transparency in Research',
                'subtitle' => 'We maintain an open citation framework to help scientists validate their experimental data and protocols.',
            ],
            [
                'title'    => 'Quality Documentation',
                'subtitle' => 'Each product includes comprehensive certificates of Analysis (COA) with detailed purity specifications.',
            ],
        ];

        foreach ($data as $item) {
            if (ScientificInsight::where('title', $item['title'])->exists()) {
                echo "title {$item['title']} already exists. Skipping...\n";
            } else {
                ScientificInsight::create($item);
                echo "title {$item['title']} inserted successfully.\n";
            }
        }
    }
}
