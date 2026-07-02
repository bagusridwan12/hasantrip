<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= esc($title) ?></h1>
        <a href="<?= base_url('admin/guest-histories') ?>" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Riwayat</h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url('admin/guest-histories/update/'.$history['id']) ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                
                <div class="form-group">
                    <label class="font-weight-bold d-block">Foto Tamu / Dokumentasi Saat Ini</label>
                    <img src="<?= base_url('assets/images/guests/'.$history['image']) ?>" alt="Foto" class="img-fluid rounded mb-2" style="max-height: 200px;">
                    <br>
                    <label class="font-weight-bold">Ganti Foto (Opsional)</label>
                    <input type="file" name="image" class="form-control-file" accept="image/*">
                    <small class="form-text text-muted">Abaikan jika tidak ingin mengganti foto. Maksimal ukuran 2MB. Format JPG, JPEG, PNG, WEBP.</small>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold">Keterangan / Testimoni <span class="text-danger">*</span></label>
                    <textarea name="description" class="form-control" rows="4" required><?= esc(old('description', $history['description'])) ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Update Data</button>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
