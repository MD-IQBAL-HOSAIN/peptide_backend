<?php

namespace Database\Seeders;

use App\Models\Researcher;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ResearcherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // Check if the researcher with the given name already exists. If not, create it.
        if (!Researcher::where('name', 'John Doe')->exists()) {
            Researcher::create([
                'name' => 'John Doe',
                'designation' => 'Senior Researcher',
                'description' => 'John is a senior researcher with expertise in AI.',
                'image' => null, // Path to the image file
            ]);
        }

        if (!Researcher::where('name', 'Jane Smith')->exists()) {
            Researcher::create([
                'name' => 'Jane Smith',
                'designation' => 'Research Assistant',
                'description' => 'Jane is a research assistant specializing in machine learning.',
                'image' => null, // Path to the image file
            ]);
        }

        if (!Researcher::where('name', 'Alice Brown')->exists()) {
            Researcher::create([
                'name' => 'Alice Brown',
                'designation' => 'Lead Scientist',
                'description' => 'Alice leads the research team with a focus on data science.',
                'image' => null, // Path to the image file
            ]);
        }

    }
}
