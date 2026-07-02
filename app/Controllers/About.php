<?php

namespace App\Controllers;

use App\Models\GuestHistoryModel;

class About extends BaseController
{
    public function index()
    {
        $guestHistoryModel = new GuestHistoryModel();
        
        $data = [
            'title'           => 'Tentang Kami',
            'guest_histories' => $guestHistoryModel->orderBy('id', 'DESC')->findAll()
        ];
        
        return view('about/index', $data);
    }
}
