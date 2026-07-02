<?php

namespace App\Controllers;

class Contact extends BaseController
{
    public function index(): string
    {
        $data = [
            'seo' => [
                'title'       => 'Hubungi Kami | HasanTrip',
                'description' => 'Hubungi HasanTrip via WhatsApp untuk booking paket wisata Bali atau sekadar bertanya.',
                'keywords'    => 'kontak hasantrip, booking tour bali, wa hasantrip',
            ]
        ];

        return view('contact/index', $data);
    }
}
