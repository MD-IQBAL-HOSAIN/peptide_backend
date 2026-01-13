<?php

namespace Database\Seeders;

use App\Models\AboutUs;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AboutUsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $about = AboutUs::where('title', 'About Prime Pepsynth')->first();

        if (!$about) {
            $about = new AboutUs();
            $about->title = "About Prime Pepsynth";
            $about->subtitle = "PrimePepSynth is a trusted name in the field of research grade peptides and biotechnology solutions. We are dedicated to empowering scientists, laboratories, and research organizations with the highest-quality compounds designed for precision, consistency, and innovation. Our mission is simple — to support the global scientific community by delivering purity and reliability in every product we produce.";
            $about->description = "At PrimePepSynth, we specialize in synthesizing and supplying peptides for laboratory and research use only. Our products are carefully developed under strict quality control standards to ensure each vial meets analytical testing requirements such as HPLC (High-Performance Liquid Chromatography) and Mass Spectrometry validation. Every compound is handled by qualified professionals and produced in facilities that follow rigorous scientific protocols.";
            $about->save();
        } else {
            $this->command->info('About Us seed already exists, skipped seeding.');
        }
    }
}
