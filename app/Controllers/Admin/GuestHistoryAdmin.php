<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GuestHistoryModel;

class GuestHistoryAdmin extends BaseController
{
    protected $guestHistoryModel;

    public function __construct()
    {
        $this->guestHistoryModel = new GuestHistoryModel();
    }

    public function index()
    {
        $data = [
            'title'     => 'Kelola Riwayat Tamu',
            'histories' => $this->guestHistoryModel->orderBy('id', 'DESC')->findAll()
        ];
        return view('admin/guest_histories/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Riwayat Tamu'
        ];
        return view('admin/guest_histories/create', $data);
    }

    public function store()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'image'       => 'uploaded[image]|max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]',
            'description' => 'required'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('_ci_validation_errors', $validation->getErrors());
        }

        $file = $this->request->getFile('image');
        $imageName = $file->getRandomName();
        $file->move('assets/images/guests', $imageName);

        $this->guestHistoryModel->insert([
            'image'       => $imageName,
            'description' => $this->request->getPost('description')
        ]);

        return redirect()->to('/admin/guest-histories')->with('success', 'Riwayat tamu berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $history = $this->guestHistoryModel->find($id);
        if (!$history) {
            return redirect()->to('/admin/guest-histories')->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'title'   => 'Edit Riwayat Tamu',
            'history' => $history
        ];
        return view('admin/guest_histories/edit', $data);
    }

    public function update($id)
    {
        $history = $this->guestHistoryModel->find($id);
        if (!$history) {
            return redirect()->to('/admin/guest-histories')->with('error', 'Data tidak ditemukan.');
        }

        $rules = [
            'description' => 'required'
        ];

        if ($this->request->getFile('image')->isValid()) {
            $rules['image'] = 'uploaded[image]|max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('_ci_validation_errors', $this->validator->getErrors());
        }

        $data = [
            'description' => $this->request->getPost('description')
        ];

        $file = $this->request->getFile('image');
        if ($file->isValid() && !$file->hasMoved()) {
            // Hapus gambar lama
            if (file_exists('assets/images/guests/' . $history['image'])) {
                unlink('assets/images/guests/' . $history['image']);
            }
            // Upload gambar baru
            $imageName = $file->getRandomName();
            $file->move('assets/images/guests', $imageName);
            $data['image'] = $imageName;
        }

        $this->guestHistoryModel->update($id, $data);
        return redirect()->to('/admin/guest-histories')->with('success', 'Riwayat tamu berhasil diperbarui.');
    }

    public function delete($id)
    {
        $history = $this->guestHistoryModel->find($id);
        if ($history) {
            if (file_exists('assets/images/guests/' . $history['image'])) {
                unlink('assets/images/guests/' . $history['image']);
            }
            $this->guestHistoryModel->delete($id);
            return redirect()->to('/admin/guest-histories')->with('success', 'Riwayat tamu berhasil dihapus.');
        }
        return redirect()->to('/admin/guest-histories')->with('error', 'Data tidak ditemukan.');
    }
}
