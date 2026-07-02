<?php

namespace App\Controllers;

use App\Models\PackageModel;

class Home extends BaseController
{
    public function index(): string
    {
        $packageModel = new PackageModel();
        
        $data = [
            'seo' => [
                'title'       => 'HasanTrip — Wisata Bali Terpercaya | Rp 700rb/trip',
                'description' => 'Paket tour Bali harga flat Rp 700.000/trip. Transport mobil AC, driver berpengalaman, max 4 orang. Booking mudah via WhatsApp.',
                'keywords'    => 'paket tour bali, wisata bali murah, hasantrip, sewa mobil bali',
            ],
            'featuredPackages' => $packageModel->getFeatured(6)
        ];

        return view('home/index', $data);
    }
}
