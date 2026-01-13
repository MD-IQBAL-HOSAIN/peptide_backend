<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            // SystemSeeder::class,
            PageSeeder::class,
            FaqSeeder::class,
            CmsSeeder::class,
            ResearcherSeeder::class,
            ScientificSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            CitationLibrarySeeder::class,
            ScientificInsightSeeder::class,
            ContactInfoSeeder::class,
            ProductDescriptionSeeder::class,
            TaxSeeder::class,
            PrecisionPeptideCarosoulSeeder::class,
            AboutUsSeeder::class,
            ResearchTypeProductSeeder::class,
            CapsulSeeder::class,

        ]);

    }
}
