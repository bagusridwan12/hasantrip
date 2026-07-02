<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PackageModel;

class PackagesAdmin extends BaseController
{
    protected $packageModel;

    public function __construct()
    {
        $this->packageModel = new PackageModel();
    }

    public function index()
    {
        $data = [
            'title'    => 'Kelola Paket Tour',
            'packages' => $this->packageModel->orderBy('sort_order', 'ASC')->orderBy('id', 'DESC')->findAll()
        ];
        return view('admin/packages/index', $data);
    }

    public function create()
    {
        return view('admin/packages/create', ['title' => 'Tambah Paket Tour']);
    }

    public function store()
    {
        if (!$this->validate($this->packageModel->getValidationRules())) {
            return redirect()->back()->withInput()->with('error', 'Data tidak valid. Silakan periksa kembali form Anda.');
        }

        $name = $this->request->getPost('name');
        $slug = $this->request->getPost('slug') ?: PackageModel::generateSlug($name);

        // Upload images
        try {
            $image_main = $this->handleImageUpload('image_main');
            $image_2    = $this->handleImageUpload('image_2');
            $image_3    = $this->handleImageUpload('image_3');
            $image_4    = $this->handleImageUpload('image_4');
            $image_5    = $this->handleImageUpload('image_5');
            $image_6    = $this->handleImageUpload('image_6');
            $image_7    = $this->handleImageUpload('image_7');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        // Prepare JSON fields
        $inclusions = array_filter(array_map('trim', explode("\n", $this->request->getPost('inclusions') ?? '')));
        $exclusions = array_filter(array_map('trim', explode("\n", $this->request->getPost('exclusions') ?? '')));
        
        $itinerary_raw = array_filter(array_map('trim', explode("\n", $this->request->getPost('itinerary') ?? '')));
        $itinerary = [];
        foreach ($itinerary_raw as $row) {
            $parts = explode('|', $row);
            if (count($parts) >= 2) {
                $itinerary[] = ['time' => trim($parts[0]), 'activity' => trim($parts[1])];
            }
        }

        $data = [
            'name'        => $name,
            'slug'        => $slug,
            'category'    => $this->request->getPost('category'),
            'duration'    => $this->request->getPost('duration'),
            'price'       => $this->request->getPost('price'),
            'price_note'  => $this->request->getPost('price_note'),
            'description' => $this->request->getPost('description'),
            'inclusions'  => json_encode(array_values($inclusions)),
            'exclusions'  => json_encode(array_values($exclusions)),
            'itinerary'   => json_encode($itinerary),
            'image_main'  => $image_main,
            'image_2'     => $image_2,
            'image_3'     => $image_3,
            'image_4'     => $image_4,
            'image_5'     => $image_5,
            'image_6'     => $image_6,
            'image_7'     => $image_7,
            'currency'    => $this->request->getPost('currency') ?? 'IDR',
            'is_featured' => $this->request->getPost('is_featured') ? 1 : 0,
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order'  => $this->request->getPost('sort_order') ?? 0,
        ];

        if (!$this->packageModel->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->packageModel->errors());
        }
        return redirect()->to('/admin/packages')->with('success', 'Paket tour berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $package = $this->packageModel->find($id);
        if (!$package) {
            return redirect()->to('/admin/packages')->with('error', 'Paket tidak ditemukan.');
        }

        $data = [
            'title'   => 'Edit Paket Tour',
            'package' => $package
        ];
        return view('admin/packages/edit', $data);
    }

    public function update($id)
    {
        $package = $this->packageModel->find($id);
        if (!$package) {
            return redirect()->to('/admin/packages')->with('error', 'Paket tidak ditemukan.');
        }

        $rules = $this->packageModel->getValidationRules();
        $rules['slug'] = "required|is_unique[packages.slug,id,$id]";

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Data tidak valid. Silakan periksa kembali form Anda.');
        }

        // Upload images
        try {
            $image_main = $this->handleImageUpload('image_main', $package['image_main']);
            $image_2    = $this->handleImageUpload('image_2', $package['image_2']);
            $image_3    = $this->handleImageUpload('image_3', $package['image_3']);
            $image_4    = $this->handleImageUpload('image_4', $package['image_4']);
            $image_5    = $this->handleImageUpload('image_5', $package['image_5']);
            $image_6    = $this->handleImageUpload('image_6', $package['image_6']);
            $image_7    = $this->handleImageUpload('image_7', $package['image_7']);
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        // Prepare JSON fields
        $inclusions = array_filter(array_map('trim', explode("\n", $this->request->getPost('inclusions') ?? '')));
        $exclusions = array_filter(array_map('trim', explode("\n", $this->request->getPost('exclusions') ?? '')));
        
        $itinerary_raw = array_filter(array_map('trim', explode("\n", $this->request->getPost('itinerary') ?? '')));
        $itinerary = [];
        foreach ($itinerary_raw as $row) {
            $parts = explode('|', $row);
            if (count($parts) >= 2) {
                $itinerary[] = ['time' => trim($parts[0]), 'activity' => trim($parts[1])];
            }
        }

        $data = [
            'id'          => $id,
            'name'        => $this->request->getPost('name'),
            'slug'        => $this->request->getPost('slug'),
            'category'    => $this->request->getPost('category'),
            'duration'    => $this->request->getPost('duration'),
            'price'       => $this->request->getPost('price'),
            'price_note'  => $this->request->getPost('price_note'),
            'description' => $this->request->getPost('description'),
            'inclusions'  => json_encode(array_values($inclusions)),
            'exclusions'  => json_encode(array_values($exclusions)),
            'itinerary'   => json_encode($itinerary),
            'image_main'  => $image_main,
            'image_2'     => $image_2,
            'image_3'     => $image_3,
            'image_4'     => $image_4,
            'image_5'     => $image_5,
            'image_6'     => $image_6,
            'image_7'     => $image_7,
            'currency'    => $this->request->getPost('currency') ?? 'IDR',
            'is_featured' => $this->request->getPost('is_featured') ? 1 : 0,
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order'  => $this->request->getPost('sort_order') ?? 0,
        ];

        if (!$this->packageModel->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->packageModel->errors());
        }

        return redirect()->to('/admin/packages')->with('success', 'Paket tour berhasil diupdate.');
    }

    public function delete($id)
    {
        $package = $this->packageModel->find($id);
        if (!$package) {
            return redirect()->to('/admin/packages')->with('error', 'Paket tidak ditemukan.');
        }

        // Hapus file gambar jika ada
        if ($package['image_main'] && file_exists(FCPATH . $package['image_main'])) unlink(FCPATH . $package['image_main']);
        if ($package['image_2'] && file_exists(FCPATH . $package['image_2'])) unlink(FCPATH . $package['image_2']);
        if ($package['image_3'] && file_exists(FCPATH . $package['image_3'])) unlink(FCPATH . $package['image_3']);
        if ($package['image_4'] && file_exists(FCPATH . $package['image_4'])) unlink(FCPATH . $package['image_4']);
        if ($package['image_5'] && file_exists(FCPATH . $package['image_5'])) unlink(FCPATH . $package['image_5']);
        if ($package['image_6'] && file_exists(FCPATH . $package['image_6'])) unlink(FCPATH . $package['image_6']);
        if ($package['image_7'] && file_exists(FCPATH . $package['image_7'])) unlink(FCPATH . $package['image_7']);

        $this->packageModel->delete($id);
        return redirect()->to('/admin/packages')->with('success', 'Paket tour berhasil dihapus.');
    }

    public function toggleStatus($id)
    {
        $package = $this->packageModel->find($id);
        if ($package) {
            $newStatus = $package['is_active'] ? 0 : 1;
            $this->packageModel->update($id, ['is_active' => $newStatus]);
            return redirect()->to('/admin/packages')->with('success', 'Status paket berhasil diubah.');
        }
        return redirect()->to('/admin/packages')->with('error', 'Paket tidak ditemukan.');
    }

    public function toggleFeatured($id)
    {
        $package = $this->packageModel->find($id);
        if ($package) {
            $newStatus = $package['is_featured'] ? 0 : 1;
            $this->packageModel->update($id, ['is_featured' => $newStatus]);
            return redirect()->to('/admin/packages')->with('success', 'Status unggulan paket berhasil diubah.');
        }
        return redirect()->to('/admin/packages')->with('error', 'Paket tidak ditemukan.');
    }

    public function moveUp($id)
    {
        $package = $this->packageModel->find($id);
        if ($package) {
            $currentOrder = $package['sort_order'];
            $this->packageModel->update($id, ['sort_order' => $currentOrder - 1]);
            return redirect()->to('/admin/packages')->with('success', 'Urutan paket berhasil dinaikkan.');
        }
        return redirect()->to('/admin/packages')->with('error', 'Paket tidak ditemukan.');
    }

    public function moveDown($id)
    {
        $package = $this->packageModel->find($id);
        if ($package) {
            $currentOrder = $package['sort_order'];
            $this->packageModel->update($id, ['sort_order' => $currentOrder + 1]);
            return redirect()->to('/admin/packages')->with('success', 'Urutan paket berhasil diturunkan.');
        }
        return redirect()->to('/admin/packages')->with('error', 'Paket tidak ditemukan.');
    }

    /**
     * Handle Image Upload
     */
    private function handleImageUpload(string $inputName, ?string $oldPath = null): ?string
    {
        $file = $this->request->getFile($inputName);

        if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE || $file->hasMoved()) {
            return $oldPath;
        }

        if (!$file->isValid()) {
            throw new \Exception($file->getErrorString() . ' (' . $inputName . ')');
        }

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array(strtolower($file->getExtension()), $allowed)) {
            throw new \Exception("Format file {$inputName} tidak didukung. Gunakan JPG, PNG, atau WEBP.");
        }
        if ($file->getSize() > 2 * 1024 * 1024) {
            throw new \Exception("Ukuran file {$inputName} maksimal 2MB.");
        }

        if ($oldPath && file_exists(FCPATH . $oldPath)) {
            unlink(FCPATH . $oldPath);
        }

        $newName = $file->getRandomName();
        $file->move(FCPATH . 'assets/images/packages/', $newName);

        return 'assets/images/packages/' . $newName;
    }
}
