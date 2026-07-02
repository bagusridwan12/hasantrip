<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PackageModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $packageModel = new PackageModel();
        
        $data = [
            'total_packages'    => $packageModel->countAllResults(),
            'active_packages'   => $packageModel->where('is_active', 1)->countAllResults(),
            'featured_packages' => $packageModel->where('is_featured', 1)->countAllResults(),
            'latest_packages'   => $packageModel->orderBy('id', 'DESC')->findAll(5),
            'title'             => 'Dashboard'
        ];

        return view('admin/dashboard/index', $data);
    }
}
