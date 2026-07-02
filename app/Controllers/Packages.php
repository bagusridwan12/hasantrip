<?php

namespace App\Controllers;

use App\Models\PackageModel;

class Packages extends BaseController
{
    public function index(): string
    {
        $packageModel = new PackageModel();
        
        $data = [
            'seo' => [
                'title'       => 'Daftar Paket Tour Bali | HasanTrip',
                'description' => 'Lihat semua paket wisata Bali terbaik dari HasanTrip. Paket private tour, murah, dan terpercaya.',
                'keywords'    => 'paket tour bali, daftar tour bali, hasantrip packages',
            ],
            'packages' => $packageModel->getActive()
        ];

        return view('packages/index', $data);
    }

    public function detail(string $slug)
    {
        $packageModel = new PackageModel();
        $package = $packageModel->getBySlug($slug);

        if (!$package) {
            return redirect()->to('/packages')->with('error', 'Paket tour tidak ditemukan.');
        }

        $data = [
            'seo' => [
                'title'       => $package['name'] . ' | HasanTrip',
                'description' => character_limiter(strip_tags($package['description']), 150),
                'keywords'    => $package['name'] . ', paket tour bali, ' . $package['category'],
            ],
            'package' => $package
        ];

        return view('packages/detail', $data);
    }
}
