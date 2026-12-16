<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $events = [
            [
                'creator_id' => 1, // Hanni Pham (hannibanni@newjeans.com)
                'title' => 'Bunnies Camp: Nonton Bareng Konser Tokyo Dome',
                'slug' => 'bunnies-camp-nonton-bareng-konser-tokyo-dome',
                'description' => 'Kumpul bareng Bunnies Indonesia untuk streaming konser legendaris NewJeans di Tokyo Dome lengkap dengan lightstick Binky Bong.',
                'max_capacity' => 50,
                'allowed_domains' => ['newjeans.com'],
            ],
            [
                'creator_id' => 2, // Kang Haering (haeringkang@newjeans.com)
                'title' => 'Dance Cover Workshop: Koreografi Supernatural & How Sweet',
                'slug' => 'dance-cover-workshop-koreografi-supernatural-how-sweet',
                'description' => 'Bedah gerakan hip-hop tahun 90-an ala NewJeans bersama koreografer profesional dari dasar hingga siap tampil.',
                'max_capacity' => 25,
                'allowed_domains' => ['newjeans.com', 'gmail.com'],
            ],
            [
                'creator_id' => 3, // Zaky Pham (phamkyy@gmail.com)
                'title' => 'Bedah Estetika Y2K dan Konsep Visual Era Get Up',
                'slug' => 'bedah-estetika-y2k-dan-konsep-visual-era-get-up',
                'description' => 'Diskusi santai seputar arah kreatif, sinematografi video musik, dan gaya busana Y2K yang dipopulerkan kembali oleh Minji, Hanni, Danielle, Haerin, dan Hyein.',
                'max_capacity' => 30,
                'allowed_domains' => ['newjeans.com', 'gmail.com'],
            ],
            [
                'creator_id' => 1, // Hanni Pham (hannibanni@newjeans.com)
                'title' => 'Phoning Trading Photocard & Merch Meetup',
                'slug' => 'phoning-trading-photocard-merch-meetup',
                'description' => 'Sesi tukar-menukar photocard album OMG, Bluebook, hingga kolaborasi Powerpuff Girls sambil ngopi bareng sesama kolektor.',
                'max_capacity' => 40,
                'allowed_domains' => ['newjeans.com'],
            ],
            [
                'creator_id' => 2, // Kang Haering (haeringkang@newjeans.com)
                'title' => 'Listening Party & Bedah Produksi Musik 250 dan FRNK',
                'slug' => 'listening-party-bedah-produksi-musik-250-dan-frnk',
                'description' => 'Mengulik elemen UK Garage, Jersey Club, dan Baltimore Club di balik lagu-lagu hits seperti Ditto, Hype Boy, dan ETA.',
                'max_capacity' => 20,
                'allowed_domains' => ['newjeans.com', 'gmail.com'],
            ],
        ];

        foreach ($events as $e) {
            Event::create($e);
        }
    }
}
