<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= esc($title) ?></h1>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Pengaturan Kontak & Tentang Kami</h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url('admin/settings/update') ?>" method="post">
                <?= csrf_field() ?>
                
                <div class="form-group">
                    <label class="font-weight-bold">Nomor WhatsApp <span class="text-danger">*</span></label>
                    <small class="form-text text-muted mb-2">Gunakan kode negara tanpa tanda plus (+). Contoh: 628123456789</small>
                    <input type="text" name="contact_wa" class="form-control" value="<?= esc($settings['contact_wa'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold">Lokasi Utama <span class="text-danger">*</span></label>
                    <input type="text" name="contact_location" class="form-control" value="<?= esc($settings['contact_location'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold">Jam Operasional <span class="text-danger">*</span></label>
                    <input type="text" name="contact_hours" class="form-control" value="<?= esc($settings['contact_hours'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold">Pesan WhatsApp Otomatis <span class="text-danger">*</span></label>
                    <small class="form-text text-muted mb-2">Pesan ini akan otomatis terisi saat tamu mengklik tombol Chat/Pesan WhatsApp.</small>
                    <textarea name="contact_wa_message" class="form-control" rows="3" required><?= esc($settings['contact_wa_message'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold">Info Lokasi Penjemputan / Keterangan Alamat <span class="text-danger">*</span></label>
                    <textarea name="contact_map_text" class="form-control" rows="3" required><?= esc($settings['contact_map_text'] ?? '') ?></textarea>
                </div>

                <hr class="my-4">
                <h5 class="font-weight-bold mb-3 text-primary">Pengaturan Halaman Tentang Kami</h5>

                <div class="form-group">
                    <label class="font-weight-bold">Deskripsi Perusahaan <span class="text-danger">*</span></label>
                    <small class="form-text text-muted mb-2">Teks pengantar utama di halaman Tentang Kami.</small>
                    <textarea name="about_description" class="form-control" rows="6" required><?= esc($settings['about_description'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold">Visi & Misi <span class="text-danger">*</span></label>
                    <textarea name="about_visi_misi" class="form-control" rows="4" required><?= esc($settings['about_visi_misi'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Pengaturan</button>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
