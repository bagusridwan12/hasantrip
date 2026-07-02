<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run()
    {
        $inclusions = json_encode([
            "Transport mobil AC",
            "BBM",
            "Driver sekaligus guide lokal",
            "Air mineral"
        ]);
        
        $exclusions = json_encode([
            "Tiket masuk destinasi",
            "Makan siang",
            "Tips guide"
        ]);

        $data = [
            [
                'name'        => 'Bali Ubud Cultural Tour',
                'slug'        => 'bali-ubud-cultural-tour',
                'category'    => 'cultural',
                'duration'    => '1 Hari',
                'price'       => 700000,
                'description' => 'Jelajahi keindahan budaya dan alam Ubud dalam satu hari. Perjalanan ini mencakup kunjungan ke Tegalalang Rice Terrace yang ikonik, Ubud Palace, dan Tirta Empul.',
                'inclusions'  => $inclusions,
                'exclusions'  => $exclusions,
                'itinerary'   => json_encode([
                    ['time' => '08:00', 'activity' => 'Pickup dari hotel/villa'],
                    ['time' => '09:30', 'activity' => 'Tegalalang Rice Terrace'],
                    ['time' => '11:30', 'activity' => 'Tirta Empul Temple'],
                    ['time' => '13:00', 'activity' => 'Makan Siang (Biaya Sendiri)'],
                    ['time' => '14:30', 'activity' => 'Monkey Forest Ubud'],
                    ['time' => '16:00', 'activity' => 'Ubud Palace & Art Market'],
                    ['time' => '17:30', 'activity' => 'Kembali ke hotel']
                ]),
                'is_featured' => 1,
                'is_active'   => 1,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Bali Tanah Lot & Sunset Tour',
                'slug'        => 'bali-tanah-lot-sunset-tour',
                'category'    => 'beach',
                'duration'    => '1 Hari',
                'price'       => 700000,
                'description' => 'Saksikan matahari terbenam paling spektakuler di Bali. Perjalanan setengah hari yang sempurna untuk mengunjungi Pura Taman Ayun dan menikmati sunset di Tanah Lot.',
                'inclusions'  => $inclusions,
                'exclusions'  => $exclusions,
                'itinerary'   => json_encode([
                    ['time' => '14:00', 'activity' => 'Pickup dari hotel/villa'],
                    ['time' => '15:30', 'activity' => 'Pura Taman Ayun Mengwi'],
                    ['time' => '17:00', 'activity' => 'Tanah Lot Temple & Sunset'],
                    ['time' => '19:00', 'activity' => 'Makan malam (Biaya Sendiri)'],
                    ['time' => '20:30', 'activity' => 'Kembali ke hotel']
                ]),
                'is_featured' => 1,
                'is_active'   => 1,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Bali Uluwatu & Kecak Tour',
                'slug'        => 'bali-uluwatu-kecak-tour',
                'category'    => 'cultural',
                'duration'    => '1 Hari',
                'price'       => 700000,
                'description' => 'Kombinasi sempurna antara budaya dan pemandangan laut yang dramatis. Saksikan Tari Kecak di tebing Uluwatu saat matahari terbenam, dilanjutkan dengan makan malam seafood di Jimbaran.',
                'inclusions'  => $inclusions,
                'exclusions'  => $exclusions,
                'itinerary'   => json_encode([
                    ['time' => '14:00', 'activity' => 'Pickup dari hotel/villa'],
                    ['time' => '15:00', 'activity' => 'Pantai Padang Padang'],
                    ['time' => '17:00', 'activity' => 'Pura Uluwatu'],
                    ['time' => '18:00', 'activity' => 'Nonton Tari Kecak Fire Dance'],
                    ['time' => '19:30', 'activity' => 'Jimbaran Seafood Dinner'],
                    ['time' => '21:30', 'activity' => 'Kembali ke hotel']
                ]),
                'is_featured' => 1,
                'is_active'   => 1,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Bali Kintamani Volcano Tour',
                'slug'        => 'bali-kintamani-volcano-tour',
                'category'    => 'nature',
                'duration'    => '1 Hari',
                'price'       => 700000,
                'description' => 'Nikmati udara sejuk pegunungan Kintamani sambil memandang kemegahan Gunung dan Danau Batur. Tur alam yang menyegarkan pikiran Anda.',
                'inclusions'  => $inclusions,
                'exclusions'  => $exclusions,
                'itinerary'   => json_encode([
                    ['time' => '08:30', 'activity' => 'Pickup dari hotel/villa'],
                    ['time' => '10:00', 'activity' => 'Desa Penglipuran'],
                    ['time' => '12:00', 'activity' => 'Kintamani - View Gunung Batur'],
                    ['time' => '12:30', 'activity' => 'Makan siang sambil melihat view'],
                    ['time' => '14:30', 'activity' => 'Pura Tirta Empul'],
                    ['time' => '16:00', 'activity' => 'Perkebunan Kopi Luwak'],
                    ['time' => '17:30', 'activity' => 'Kembali ke hotel']
                ]),
                'is_featured' => 0,
                'is_active'   => 1,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Bali Besakih & East Bali Tour',
                'slug'        => 'bali-besakih-east-bali-tour',
                'category'    => 'adventure',
                'duration'    => '1 Hari',
                'price'       => 700000,
                'description' => 'Menjelajahi Bali bagian timur, termasuk Pura Besakih yang merupakan pura terbesar di Bali, serta keindahan arsitektur air di Tirta Gangga.',
                'inclusions'  => $inclusions,
                'exclusions'  => $exclusions,
                'itinerary'   => json_encode([
                    ['time' => '08:00', 'activity' => 'Pickup dari hotel/villa'],
                    ['time' => '09:30', 'activity' => 'Kerta Gosa Klungkung'],
                    ['time' => '11:00', 'activity' => 'Pura Besakih (Mother Temple)'],
                    ['time' => '13:00', 'activity' => 'Makan Siang'],
                    ['time' => '14:30', 'activity' => 'Tirta Gangga Water Palace'],
                    ['time' => '16:00', 'activity' => 'Taman Ujung Sukasada'],
                    ['time' => '17:30', 'activity' => 'Kembali ke hotel']
                ]),
                'is_featured' => 0,
                'is_active'   => 1,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Bali Waterfall & Nature Tour',
                'slug'        => 'bali-waterfall-nature-tour',
                'category'    => 'nature',
                'duration'    => '1 Hari',
                'price'       => 700000,
                'description' => 'Khusus bagi pencinta alam dan fotografi, tur ini akan membawa Anda ke beberapa air terjun tersembunyi terbaik di Bali Utara.',
                'inclusions'  => $inclusions,
                'exclusions'  => $exclusions,
                'itinerary'   => json_encode([
                    ['time' => '07:30', 'activity' => 'Pickup dari hotel/villa'],
                    ['time' => '09:30', 'activity' => 'Ulun Danu Beratan Temple'],
                    ['time' => '11:00', 'activity' => 'Handara Gate'],
                    ['time' => '12:30', 'activity' => 'Makan Siang'],
                    ['time' => '14:00', 'activity' => 'Banyumala Twin Waterfall'],
                    ['time' => '16:30', 'activity' => 'Jatiluwih Rice Terrace'],
                    ['time' => '18:00', 'activity' => 'Kembali ke hotel']
                ]),
                'is_featured' => 1,
                'is_active'   => 1,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ]
        ];

        $this->db->table('packages')->insertBatch($data);
    }
}
