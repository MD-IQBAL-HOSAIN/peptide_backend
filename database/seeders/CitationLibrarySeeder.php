<?php

namespace Database\Seeders;

use App\Models\CitationLibrary;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitationLibrarySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'code' => 'BPC-150',
                'title' => 'Mechanisms Of action and pharmacological effects Of BPC 157',
                'subtitle' => 'Journal of Physiology and Pharmacology',
                'serial_no' => 'DOI: 10.1016/j.jpp.2018.05.001',
                'button_text'   => 'https://example.com',
                'year' => 2016,
            ],
            [
                'code' => 'BPC-151',
                'title' => 'Impact Of BPC 157 on neuroprotection and neurodegenerative diseases',
                'subtitle' => 'Neuroscience Letters',
                'serial_no' => 'DOI: 10.1016/j.nsl.2018.06.002',
                'button_text'   => 'https://example.com',
                'year' => 2008,
            ]
        ];

        $message = '';

        foreach ($data as $item) {

            // Check only by CODE
            if (CitationLibrary::where('code', $item['code'])->exists()) {

                $message .= "Citation Library ({$item['code']}) already exists...\n";
            } else {

                CitationLibrary::create($item);
                $message .= "Citation Library ({$item['code']}) inserted successfully !!\n";
            }
        }

        echo $message;
    }
}
