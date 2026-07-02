<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="m-0 font-weight-bold text-dark">Daftar Paket Tour</h5>
        <a href="<?= base_url('admin/packages/create') ?>" class="btn btn-primary"><i class="fas fa-plus mr-2"></i>Tambah Paket Baru</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="bg-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="10%">Urutan</th>
                        <th width="10%">Foto</th>
                        <th width="20%">Nama Paket</th>
                        <th width="15%">Kategori</th>
                        <th width="15%">Harga</th>
                        <th width="10%">Status</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($packages)): ?>
                        <tr><td colspan="8" class="text-center py-4">Belum ada data paket.</td></tr>
                    <?php else: ?>
                        <?php $i = 1; foreach ($packages as $pkg): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="mr-2"><?= $pkg['sort_order'] ?></span>
                                        <div class="d-flex flex-column">
                                            <a href="<?= base_url('admin/packages/move-up/'.$pkg['id']) ?>" class="text-secondary" style="line-height: 1;"><i class="fas fa-chevron-up"></i></a>
                                            <a href="<?= base_url('admin/packages/move-down/'.$pkg['id']) ?>" class="text-secondary" style="line-height: 1;"><i class="fas fa-chevron-down"></i></a>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($pkg['image_main']): ?>
                                        <img src="<?= base_url($pkg['image_main']) ?>" alt="Foto" class="img-thumbnail" style="height:50px; width:50px; object-fit:cover;">
                                    <?php else: ?>
                                        <div class="bg-light text-center border" style="height:50px; width:50px; line-height:50px;"><i class="fas fa-image text-muted"></i></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?= esc($pkg['name']) ?></strong><br>
                                    <?php if ($pkg['is_featured']): ?>
                                        <span class="badge badge-warning text-dark mt-1" style="font-size: 10px;"><i class="fas fa-star"></i> Featured</span>
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge badge-info"><?= esc(ucfirst($pkg['category'])) ?></span></td>
                                <td><?= (isset($pkg['currency']) && $pkg['currency'] == 'USD') ? '$' . number_format($pkg['price'], 2, '.', ',') : 'Rp ' . number_format($pkg['price'], 0, ',', '.') ?></td>
                                <td>
                                    <?php if ($pkg['is_active']): ?>
                                        <span class="badge badge-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex">
                                        <!-- Form Toggle Featured -->
                                        <form action="<?= base_url('admin/packages/toggle-featured/'.$pkg['id']) ?>" method="post" class="mr-1">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-<?= $pkg['is_featured'] ? 'warning' : 'outline-warning' ?>" title="<?= $pkg['is_featured'] ? 'Hapus dari Unggulan' : 'Jadikan Unggulan' ?>">
                                                <i class="fas fa-star"></i>
                                            </button>
                                        </form>

                                        <!-- Form Toggle Active -->
                                        <form action="<?= base_url('admin/packages/toggle/'.$pkg['id']) ?>" method="post" class="mr-1">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-<?= $pkg['is_active'] ? 'secondary' : 'success' ?>" title="<?= $pkg['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?>">
                                                <i class="fas fa-<?= $pkg['is_active'] ? 'eye-slash' : 'eye' ?>"></i>
                                            </button>
                                        </form>
                                        
                                        <a href="<?= base_url('admin/packages/edit/'.$pkg['id']) ?>" class="btn btn-sm btn-info mr-1" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="<?= base_url('admin/packages/delete/'.$pkg['id']) ?>" method="post" onsubmit="return confirm('Apakah Anda yakin ingin menghapus paket ini?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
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
