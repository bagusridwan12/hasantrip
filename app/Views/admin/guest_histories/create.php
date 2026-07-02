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
            <h6 class="m-0 font-weight-bold text-primary">Form Tambah Riwayat</h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url('admin/guest-histories/store') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                
                <div class="form-group">
                    <label class="font-weight-bold">Foto Tamu / Dokumentasi <span class="text-danger">*</span></label>
                    <input type="file" name="image" class="form-control-file" accept="image/*" required>
                    <small class="form-text text-muted">Maksimal ukuran 2MB. Format JPG, JPEG, PNG, WEBP.</small>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold">Keterangan / Testimoni <span class="text-danger">*</span></label>
                    <textarea name="description" class="form-control" rows="4" required><?= old('description') ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Data</button>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
