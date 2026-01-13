<?php

namespace Database\Seeders;

use App\Models\ContactInfo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContactInfoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'title' => 'hello@primepepsynth.com',
                'image' => null,
            ],
            [
                'title' => 'Mon - Fri / Except Holidays Orders placed and paid after 12 PM PST are shipped the following business day',
                'image' => null,
            ],
            [
                'title' => 'P-Sciences 2255 Glades Rd., Suite 324A Boca Raton, FL 33431 USA',
                'image' => null,
            ],
        ];

        $message = ''; // Initialize an empty string to hold the messages

        foreach ($data as $item) {
            if (ContactInfo::where('title', $item['title'])->exists()) {
                $message .= "COntact Info already exists...\n"; // Append message if COntact Info exists
            } else {
                ContactInfo::create($item);
                $message .= "COntact Info inserted successfully !!\n"; // Append message if COntact Info is inserted
            }
        }

        echo $message; // Output all the messages at once
    }
}
