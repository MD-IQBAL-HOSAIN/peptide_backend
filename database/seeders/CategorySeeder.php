<?php
namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'title'  => 'purchase peptides',
                'status' => 'active',
            ],
            [
                'title'  => 'Peptide Capsules',
                'status' => 'active',
            ],
            [
                'title'  => 'Peptide Blends',
                'status' => 'active',
            ],
        ];

        $message = ''; // Initialize an empty string to hold the messages

        foreach ($data as $item) {
            if (Category::where('title', $item['title'])->exists()) {
                $message .= "Category already exists...\n"; // Append message if category exists
            } else {
                Category::create($item);
                $message .= "Category inserted successfully !!\n"; // Append message if category is inserted
            }
        }

        echo $message; // Output all the messages at once
    }
}
