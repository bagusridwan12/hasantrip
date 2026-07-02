<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card card-stat bg-primary text-white">
            <div class="card-body">
                <h6 class="card-title text-uppercase mb-2">Total Paket</h6>
                <h2 class="m-0 font-weight-bold"><?= $total_packages ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-stat bg-success text-white">
            <div class="card-body">
                <h6 class="card-title text-uppercase mb-2">Paket Aktif</h6>
                <h2 class="m-0 font-weight-bold"><?= $active_packages ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-stat bg-warning text-dark">
            <div class="card-body">
                <h6 class="card-title text-uppercase mb-2">Paket Featured</h6>
                <h2 class="m-0 font-weight-bold"><?= $featured_packages ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="card card-stat">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <h5 class="m-0 font-weight-bold text-dark">5 Paket Terbaru</h5>
        <a href="<?= base_url('admin/packages') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Paket</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($latest_packages)): ?>
                        <tr><td colspan="5" class="text-center py-4">Belum ada paket wisata.</td></tr>
                    <?php else: ?>
                        <?php $i = 1; foreach ($latest_packages as $pkg): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><strong><?= esc($pkg['name']) ?></strong></td>
                                <td><span class="badge badge-info"><?= esc(ucfirst($pkg['category'])) ?></span></td>
                                <td>Rp <?= number_format($pkg['price'], 0, ',', '.') ?></td>
                                <td>
                                    <?php if ($pkg['is_active']): ?>
                                        <span class="badge badge-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
