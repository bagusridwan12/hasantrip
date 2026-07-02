<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h5 class="m-0 font-weight-bold text-dark">Edit Paket Tour</h5>
    </div>
    <div class="card-body">
        <form action="<?= base_url('admin/packages/update/'.$package['id']) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label class="font-weight-bold">Nama Paket <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control" value="<?= old('name', $package['name']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Slug / URL (Otomatis)</label>
                        <input type="text" name="slug" id="slug" class="form-control" value="<?= old('slug', $package['slug']) ?>" readonly>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Kategori <span class="text-danger">*</span></label>
                            <select name="category" class="form-control" required>
                                <?php $cat = old('category', $package['category']); ?>
                                <option value="cultural" <?= $cat == 'cultural' ? 'selected' : '' ?>>Cultural</option>
                                <option value="adventure" <?= $cat == 'adventure' ? 'selected' : '' ?>>Adventure</option>
                                <option value="beach" <?= $cat == 'beach' ? 'selected' : '' ?>>Beach</option>
                                <option value="nature" <?= $cat == 'nature' ? 'selected' : '' ?>>Nature</option>
                                <option value="family" <?= $cat == 'family' ? 'selected' : '' ?>>Family</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Durasi <span class="text-danger">*</span></label>
                            <input type="text" name="duration" class="form-control" value="<?= old('duration', $package['duration']) ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Harga (Opsional)</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <select name="currency" class="form-control" style="border-top-right-radius: 0; border-bottom-right-radius: 0;">
                                        <option value="IDR" <?= old('currency', $package['currency'] ?? 'IDR') == 'IDR' ? 'selected' : '' ?>>Rp</option>
                                        <option value="USD" <?= old('currency', $package['currency'] ?? 'IDR') == 'USD' ? 'selected' : '' ?>>$</option>
                                    </select>
                                </div>
                                <input type="number" step="0.01" name="price" class="form-control" value="<?= old('price', (float)$package['price']) ?>">
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Catatan Harga</label>
                            <input type="text" name="price_note" class="form-control" value="<?= old('price_note', $package['price_note']) ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Deskripsi Lengkap <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="5" required><?= old('description', $package['description']) ?></textarea>
                    </div>

                    <?php
                        // Format JSON back to text for textarea
                        $inclusions = implode("\n", json_decode($package['inclusions'], true) ?? []);
                        $exclusions = implode("\n", json_decode($package['exclusions'], true) ?? []);
                        $itineraryArr = json_decode($package['itinerary'], true) ?? [];
                        $itineraryTxt = '';
                        foreach ($itineraryArr as $it) {
                            $itineraryTxt .= $it['time'] . ' | ' . $it['activity'] . "\n";
                        }
                    ?>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Termasuk (Inclusions)</label>
                            <textarea name="inclusions" class="form-control" rows="4" placeholder="Satu item per baris..."><?= old('inclusions', $inclusions) ?></textarea>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Tidak Termasuk (Exclusions)</label>
                            <textarea name="exclusions" class="form-control" rows="4" placeholder="Satu item per baris..."><?= old('exclusions', $exclusions) ?></textarea>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Itinerary</label>
                        <textarea name="itinerary" class="form-control" rows="5" placeholder="08:00 | Pickup dari hotel&#10;10:00 | Tiba di Tanah Lot"><?= old('itinerary', trim($itineraryTxt)) ?></textarea>
                        <small class="text-muted">Format: <code>Waktu | Aktivitas</code> per baris.</small>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card bg-light mb-4 border-0">
                        <div class="card-body">
                            <h6 class="font-weight-bold mb-3">Pengaturan Publikasi</h6>
                            
                            <div class="custom-control custom-switch mb-3">
                                <input type="checkbox" class="custom-control-input" id="isActive" name="is_active" value="1" <?= old('is_active', $package['is_active']) == '1' ? 'checked' : '' ?>>
                                <label class="custom-control-label" for="isActive">Paket Aktif</label>
                            </div>

                            <div class="custom-control custom-switch mb-3">
                                <input type="checkbox" class="custom-control-input" id="isFeatured" name="is_featured" value="1" <?= old('is_featured', $package['is_featured']) == '1' ? 'checked' : '' ?>>
                                <label class="custom-control-label" for="isFeatured">Tampilkan di Beranda (Featured)</label>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">Urutan Tampil</label>
                                <input type="number" name="sort_order" class="form-control" value="<?= old('sort_order', $package['sort_order']) ?>">
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 bg-light">
                        <div class="card-body">
                            <h6 class="font-weight-bold mb-3">Foto Paket</h6>
                            <p class="small text-muted mb-3">Biarkan kosong jika tidak ingin mengubah foto.</p>
                            
                            <div class="form-group border-bottom pb-3">
                                <label>Foto Utama (Cover)</label>
                                <?php if ($package['image_main']): ?>
                                    <div class="mb-2"><img src="<?= base_url($package['image_main']) ?>" alt="Foto Utama" class="img-thumbnail" width="100"></div>
                                <?php endif; ?>
                                <input type="file" name="image_main" class="form-control-file" accept="image/*, .webp">
                            </div>
                            
                            <div class="form-group border-bottom pb-3">
                                <label>Foto Tambahan 1</label>
                                <?php if ($package['image_2']): ?>
                                    <div class="mb-2"><img src="<?= base_url($package['image_2']) ?>" alt="Foto 2" class="img-thumbnail" width="100"></div>
                                <?php endif; ?>
                                <input type="file" name="image_2" class="form-control-file" accept="image/*, .webp">
                            </div>
                            
                            <div class="form-group border-bottom pb-3">
                                <label>Foto Tambahan 2</label>
                                <?php if ($package['image_3']): ?>
                                    <div class="mb-2"><img src="<?= base_url($package['image_3']) ?>" alt="Foto 3" class="img-thumbnail" width="100"></div>
                                <?php endif; ?>
                                <input type="file" name="image_3" class="form-control-file" accept="image/*, .webp">
                            </div>

                            <div class="form-group border-bottom pb-3">
                                <label>Foto Tambahan 3</label>
                                <?php if ($package['image_4']): ?>
                                    <div class="mb-2"><img src="<?= base_url($package['image_4']) ?>" alt="Foto 4" class="img-thumbnail" width="100"></div>
                                <?php endif; ?>
                                <input type="file" name="image_4" class="form-control-file" accept="image/*, .webp">
                            </div>

                            <div class="form-group border-bottom pb-3">
                                <label>Foto Tambahan 4</label>
                                <?php if ($package['image_5']): ?>
                                    <div class="mb-2"><img src="<?= base_url($package['image_5']) ?>" alt="Foto 5" class="img-thumbnail" width="100"></div>
                                <?php endif; ?>
                                <input type="file" name="image_5" class="form-control-file" accept="image/*, .webp">
                            </div>

                            <div class="form-group border-bottom pb-3">
                                <label>Foto Tambahan 5</label>
                                <?php if ($package['image_6']): ?>
                                    <div class="mb-2"><img src="<?= base_url($package['image_6']) ?>" alt="Foto 6" class="img-thumbnail" width="100"></div>
                                <?php endif; ?>
                                <input type="file" name="image_6" class="form-control-file" accept="image/*, .webp">
                            </div>

                            <div class="form-group">
                                <label>Foto Tambahan 6</label>
                                <?php if ($package['image_7']): ?>
                                    <div class="mb-2"><img src="<?= base_url($package['image_7']) ?>" alt="Foto 7" class="img-thumbnail" width="100"></div>
                                <?php endif; ?>
                                <input type="file" name="image_7" class="form-control-file" accept="image/*, .webp">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <hr>
            <div class="d-flex justify-content-between">
                <a href="<?= base_url('admin/packages') ?>" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary px-4 font-weight-bold"><i class="fas fa-save mr-2"></i> Update Paket</button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const name = document.querySelector('#name');
    const slug = document.querySelector('#slug');

    name.addEventListener('keyup', function() {
        let preslug = name.value;
        preslug = preslug.replace(/ /g,"-");
        slug.value = preslug.toLowerCase().replace(/[^a-z0-9\-]/g, "").replace(/-+/g, '-');
    });
</script>
<?= $this->endSection() ?>
