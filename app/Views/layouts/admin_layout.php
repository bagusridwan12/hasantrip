<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin Dashboard') ?> - HasanTrip Admin</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('admin-assets/admin.css') ?>">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f4f6f9; }
        .sidebar { height: 100vh; background: #004D40; color: #fff; position: fixed; width: 250px; }
        .sidebar a { color: rgba(255,255,255,0.8); text-decoration: none; display: block; padding: 12px 20px; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.1); color: #fff; }
        .sidebar .brand { padding: 20px; font-size: 24px; font-weight: bold; border-bottom: 1px solid rgba(255,255,255,0.1); font-family: 'Playfair Display', serif;}
        .sidebar .brand span { color: #FF6B35; }
        .main-content { margin-left: 250px; padding: 30px; }
        .topbar { background: #fff; padding: 15px 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; border-radius: 8px; }
        .card-stat { border: none; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand">HasanTrip<span>.</span></div>
        <div class="mt-3">
            <a href="<?= base_url('admin/dashboard') ?>" class="<?= uri_string() == 'admin/dashboard' || uri_string() == 'admin' ? 'active' : '' ?>"><i class="fas fa-home mr-2"></i> Dashboard</a>
            <a href="<?= base_url('admin/packages') ?>" class="<?= strpos(uri_string(), 'admin/packages') === 0 ? 'active' : '' ?>"><i class="fas fa-box mr-2"></i> Kelola Paket</a>
            <a href="<?= base_url('admin/guest-histories') ?>" class="<?= strpos(uri_string(), 'admin/guest-histories') === 0 ? 'active' : '' ?>"><i class="fas fa-camera-retro mr-2"></i> Riwayat Tamu</a>
            <a href="<?= base_url('admin/settings') ?>" class="<?= strpos(uri_string(), 'admin/settings') === 0 ? 'active' : '' ?>"><i class="fas fa-cog mr-2"></i> Pengaturan Kontak</a>
            <a href="<?= base_url() ?>" target="_blank"><i class="fas fa-external-link-alt mr-2"></i> Lihat Website</a>
            <a href="<?= base_url('admin/logout') ?>" class="text-danger mt-5"><i class="fas fa-sign-out-alt mr-2"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="topbar">
            <h4 class="m-0 font-weight-bold text-dark"><?= esc($title ?? 'Dashboard') ?></h4>
            <div>
                Halo, <strong><?= session()->get('admin_name') ?></strong>
            </div>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        <?php endif; ?>

        <?php if (isset(session()->getFlashdata('_ci_validation_errors')[0])): ?>
             <div class="alert alert-danger alert-dismissible fade show">
                 <?= \Config\Services::validation()->listErrors() ?>
                 <button type="button" class="close" data-dismiss="alert">&times;</button>
             </div>
        <?php elseif (session()->has('errors')): ?>
             <div class="alert alert-danger alert-dismissible fade show">
                 <ul>
                 <?php foreach (session('errors') as $error): ?>
                     <li><?= esc($error) ?></li>
                 <?php endforeach ?>
                 </ul>
                 <button type="button" class="close" data-dismiss="alert">&times;</button>
             </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </div>

    <script src="<?= base_url('assets/js/jquery-3.4.1.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/bootstrap.min.js') ?>"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
