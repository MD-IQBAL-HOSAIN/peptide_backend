<?php

namespace Database\Seeders;

use App\Models\CMS;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CmsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            //Prime Pep Synth for id 1
            [
                'id' => 1,
                'title' => 'About PrimePepSynth',
                'subtitle' => 'Science deserves precision — and that’s what we deliver.',
                'description' => 'PrimePepSynth is dedicated to supplying the highest quality research-grade peptides to scientists and laboratories worldwide. Our peptides undergo rigorous third-party testing and verification to ensure exceptional purity and consistency for your critical research applications. With state-of-the-art synthesis processes and comprehensive quality control measures, we deliver products that meet the exacting standards of the cientific community.',
                'feture_one' => '99% Purity Guarantee',
                'feture_two' => 'HPLC & Mass Spectrometry Verified',
                'feture_three' => 'Certificate of Analysis Available with Every Product',
                'feture_four' => null,
                'feture_five' => null,
                'feture_six' => null,
                'feture_seven' => null,
                'feture_eight' => null,
                'feture_nine' => null,
                'feture_ten' => null,
                'image_one' => null,
                'image_two' => null,
                'image_three' => null,
                'image_four' => null,
            ],
            //Scientific References & Publications for id : 2
            [
                'id' => 2,
                'title' => 'Scientific References & Publications',
                'subtitle' => null,
                'description' => 'Every PrimePepSynth peptide is backed by peer-reviewed research and validated through laboratory-grade testing. We ensure full transparency by citing relevant scientific literature for each compound.',
                'feture_one' => null,
                'feture_two' => null,
                'feture_three' => null,
                'feture_four' => null,
                'feture_five' => null,
                'feture_six' => null,
                'feture_seven' => null,
                'feture_eight' => null,
                'feture_nine' => null,
                'feture_ten' => null,
                'image_one' => null,
                'image_two' => null,
                'image_three' => null,
                'image_four' => null,
            ],
            //precition-peptide for id : 3
            [
                'id' => 3,
                'title' => 'Precision Peptides for Advanced Research',
                'subtitle' => 'High-purity, lab-tested peptides trusted by scientists worldwide.',
                'description' => 'For laboratory research purposes only. Not for human or veterinary use.',
                'feture_one' => 'Explore Peptides',
                'feture_two' => 'Learn About Research Standards',
                'feture_three' => null,
                'feture_four' => null,
                'feture_five' => null,
                'feture_six' => null,
                'feture_seven' => null,
                'feture_eight' => null,
                'feture_nine' => null,
                'feture_ten' => null,
                'image_one' => null,
                'image_two' => null,
                'image_three' => null,
                'image_four' => null,
            ],
            //Trusted by Researchers for id : 4
            [
                'id' => 4,
                'title' => 'Trusted by Researchers',
                'subtitle' => 'What scientists say about our peptides',
                'description' => null,
                'feture_one' => null,
                'feture_two' => null,
                'feture_three' => null,
                'feture_four' => null,
                'feture_five' => null,
                'feture_six' => null,
                'feture_seven' => null,
                'feture_eight' => null,
                'feture_nine' => null,
                'feture_ten' => null,
                'image_one' => null,
                'image_two' => null,
                'image_three' => null,
                'image_four' => null,
            ],
            //browse product for id : 5
            [
                'id' => 5,
                'title' => 'Ready to enhance your research with precision-grade peptides?',
                'subtitle' => 'Join thousands of researchers worldwide who trust PrimePepSynth for their critical studies.',
                'description' => null,
                'feture_one' => 'Browse Products',
                'feture_two' => null,
                'feture_three' => null,
                'feture_four' => null,
                'feture_five' => null,
                'feture_six' => null,
                'feture_seven' => null,
                'feture_eight' => null,
                'feture_nine' => null,
                'feture_ten' => null,
                'image_one' => null,
                'image_two' => null,
                'image_three' => null,
                'image_four' => null,
            ],
            //ScientificResearch & Scientific Citations for id : 6
            [
                'id' => 6,
                'title' => 'Research & Scientific Citations',
                'subtitle' => 'Citation Library',
                'description' => 'We believe in science-backed innovation. Every peptide we offer is supported by verified research and peer-reviewed studies. PrimePepSynth is committed to advancing scientific research through the transparent sharing of data, analytical results, and verified references. Each peptide in our catalog is backed by credible literature and laboratory validation. Below, you will find summarized references from peer-reviewed journals and relevant scientific studies that form the foundation of our research philosophy. Our dedication to scientific integrity ensures that researchers have access to the highest quality compounds with comprehensive documentation.',
                'feture_one' => 'Explore peer-reviewed research supporting each peptide compound in our catalog',
                'feture_two' => null,
                'feture_three' => null,
                'feture_four' => null,
                'feture_five' => null,
                'feture_six' => null,
                'feture_seven' => null,
                'feture_eight' => null,
                'feture_nine' => null,
                'feture_ten' => null,
                'image_one' => null,
                'image_two' => null,
                'image_three' => null,
                'image_four' => null,
            ],
            //Scientific Insights for id : 7
            [
                'id' => 7,
                'title' => 'Scientific Insights',
                'subtitle' => 'Our commitment to quality, transparency, and scientific rigor',
                'description' => null,
                'feture_one' => null,
                'feture_two' => null,
                'feture_three' => null,
                'feture_four' => null,
                'feture_five' => null,
                'feture_six' => null,
                'feture_seven' => null,
                'feture_eight' => null,
                'feture_nine' => null,
                'feture_ten' => null,
                'image_one' => null,
                'image_two' => null,
                'image_three' => null,
                'image_four' => null,
            ],
            //get in touch for id : 8
            [
                'id' => 8,
                'title' => 'Get in Touch',
                'subtitle' => 'If you have any questions regarding our peptides, quality assurance process, or custom synthesis options, please do not hesitate to contact our support team. We are always here to help you achieve your research goals with confidence.',
                'description' => null,
                'feture_one' => 'Contact Us',
                'feture_two' => null,
                'feture_three' => null,
                'feture_four' => null,
                'feture_five' => null,
                'feture_six' => null,
                'feture_seven' => null,
                'feture_eight' => null,
                'feture_nine' => null,
                'feture_ten' => null,
                'image_one' => null,
                'image_two' => null,
                'image_three' => null,
                'image_four' => null,
            ],
            //contact us info for id : 9
            [
                'id' => 9,
                'title' => 'Contact Us',
                'subtitle' => 'We are here to answer your questions about  our peptides, standards, or research collaborations.',
                'description' => null,
                'feture_one' => 'Contact Information',
                'feture_two' => null,
                'feture_three' => null,
                'feture_four' => null,
                'feture_five' => null,
                'feture_six' => null,
                'feture_seven' => null,
                'feture_eight' => null,
                'feture_nine' => null,
                'feture_ten' => null,
                'image_one' => null,
                'image_two' => null,
                'image_three' => null,
                'image_four' => null,
            ],
            [
                'id' => 10,
                'title' => null,
                'subtitle' => null,
                'description' => null,
                'feture_one' => null,
                'feture_two' => null,
                'feture_three' => null,
                'feture_four' => null,
                'feture_five' => null,
                'feture_six' => null,
                'feture_seven' => null,
                'feture_eight' => null,
                'feture_nine' => null,
                'feture_ten' => null,
                'image_one' => null,
                'image_two' => null,
                'image_three' => null,
                'image_four' => null,
            ],
        ];

        foreach ($data as $item) {
            if (CMS::where('id', $item['id'])->exists()) {
                echo "ID {$item['id']} already exists. Skipping...\n"; // Newline Added
            } else {
                CMS::create($item);
                echo "ID {$item['id']} inserted successfully.\n"; // Newline Added
            }
        }
    }
}
