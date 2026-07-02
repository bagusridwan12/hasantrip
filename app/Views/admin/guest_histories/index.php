<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= esc($title) ?></h1>
        <a href="<?= base_url('admin/guest-histories/create') ?>" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Riwayat Tamu
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Riwayat Tamu</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="20%">Foto</th>
                            <th>Deskripsi / Testimoni</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($histories)): ?>
                            <tr>
                                <td colspan="4" class="text-center">Belum ada data riwayat tamu.</td>
                            </tr>
                        <?php else: ?>
                            <?php $i = 1; foreach ($histories as $h): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td>
                                        <img src="<?= base_url('assets/images/guests/' . $h['image']) ?>" alt="Foto Tamu" class="img-fluid rounded" style="max-height: 100px;">
                                    </td>
                                    <td><?= nl2br(esc($h['description'])) ?></td>
                                    <td>
                                        <a href="<?= base_url('admin/guest-histories/edit/'.$h['id']) ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                        <form action="<?= base_url('admin/guest-histories/delete/'.$h['id']) ?>" method="post" class="d-inline">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
