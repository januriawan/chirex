<?php
$csrfField = (string) csrf_field();
$isLogin = $module === 'formlogin';
$standalone = $isLogin;
$publicLinks = [
    '' => ['Beranda', 'house'],
    'diagnosa' => ['Diagnosis', 'stethoscope'],
    'riwayat' => ['Riwayat', 'clock-rotate-left'],
    'keterangan' => ['Keterangan', 'book-open'],
    'harga' => ['Info harga', 'chart-line'],
    'bantuan' => ['Bantuan', 'circle-question'],
    'tentang' => ['Tentang Chirex', 'circle-info'],
];
$adminLinks = [
    'admin' => ['Admin', 'users'],
    'penyakit' => ['Penyakit', 'notes-medical'],
    'gejala' => ['Gejala', 'list-check'],
    'pengetahuan' => ['Basis pengetahuan', 'database'],
    'post' => ['Post keterangan', 'file-lines'],
    'password' => ['Ubah kata sandi', 'key'],
];
$pageTitle = ($publicLinks + $adminLinks + [
    'formlogin' => ['Masuk pakar'],
    'riwayat-detail' => ['Hasil diagnosis'],
])[$module][0];
$activePage = $module === 'riwayat-detail' ? 'riwayat' : $module;
$navGroups = $isAdminPage
    ? ['Pengelolaan' => $adminLinks, 'Situs publik' => array_intersect_key($publicLinks, array_flip(['', 'riwayat', 'bantuan']))]
    : ['Sistem pakar unggas' => $publicLinks];
?>
<!doctype html>
<html lang="id">
<head>
    <base href="<?= e(url('/')) ?>/">
    <?php require __DIR__.'/theme-head.php'; ?>
    <?php if (!$isAdminPage && !$isLogin): ?>
        <link rel="stylesheet" href="css/chirex.css?v=12">
    <?php endif; ?>
    <script src="aset/bootstrap-5.3.9/bootstrap.bundle.min.js" defer></script>
    <script src="js/chirex.js?v=5" defer></script>
    <?php if (in_array($module, ['penyakit', 'post'], true)): ?>
        <script src="aset/jQuery-2.js"></script>
    <?php endif; ?>
    <?php if ($module === 'post' && in_array($act, ['tambahpost', 'editpost'], true)): ?>
        <script src="aset/ckeditor/ckeditor.js"></script>
    <?php endif; ?>
</head>
<body class="td-page td-admin chirex-admin<?= $isLogin ? ' standalone-page auth-page' : '' ?>">
<a class="skip-link" href="<?= e(request()->fullUrl()) ?>#main-content">Lewati ke konten</a>
<?php if ($isLogin): ?>
    <main id="main-content" tabindex="-1">
        <?php require $moduleView; ?>
    </main>
<?php else: ?>
    <aside class="sidebar offcanvas-lg offcanvas-start" id="application-nav" tabindex="-1" aria-labelledby="site-brand">
        <div class="sidebar-head">
            <div class="sidebar-brand-row">
                <a class="brand" href="<?= $isAdminPage ? 'admin' : './' ?>" id="site-brand">
                    <img src="favicon.png?v=3" width="38" height="38" alt="">
                    Chirex<span class="brand-dot">.</span>
                </a>
                <button class="btn icon-button sidebar-close" type="button" data-bs-dismiss="offcanvas" data-bs-target="#application-nav" aria-label="Tutup menu">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
            </div>
        </div>
        <nav class="sidebar-scroll" aria-label="<?= $isAdminPage ? 'Navigasi panel pakar' : 'Navigasi utama' ?>">
            <?php foreach ($navGroups as $group => $links): ?>
                <div class="nav-group">
                    <p class="nav-label"><?= e($group) ?></p>
                    <?php foreach ($links as $path => [$label, $icon]): ?>
                        <a class="nav-link" href="<?= e($path ?: './') ?>"<?= $activePage === $path ? ' aria-current="page"' : '' ?>>
                            <i class="fa-solid fa-<?= e($icon) ?>" aria-hidden="true"></i>
                            <?= e($label) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar-bottom">
            <?php if ($username !== null): ?>
                <div class="sidebar-user">
                    <span class="avatar avatar--blue" aria-hidden="true"><?= e(strtoupper(substr($username, 0, 2))) ?></span>
                    <span><strong><?= e($username) ?></strong><small>Pakar Chirex</small></span>
                    <form action="logout.php" method="post">
                        <?= $csrfField ?>
                        <button class="btn icon-button icon-button--plain" type="submit" aria-label="Keluar" title="Keluar">
                            <i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i>
                        </button>
                    </form>
                </div>
            <?php else: ?>
                <a class="nav-link" href="formlogin"><i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i> Masuk pakar</a>
            <?php endif; ?>
        </div>
    </aside>

    <div class="app-frame">
        <header class="topbar">
            <button class="btn icon-button mobile-menu" type="button" data-bs-toggle="offcanvas" data-bs-target="#application-nav" aria-controls="application-nav">
                <i class="fa-solid fa-bars" aria-hidden="true"></i> Menu
            </button>
            <div class="topbar-breadcrumb"><span><?= $isAdminPage ? 'Panel pakar' : 'Chirex' ?></span><i class="fa-solid fa-angle-right" aria-hidden="true"></i><strong><?= e($pageTitle) ?></strong></div>
            <div class="topbar-actions">
                <?php if (!$isAdminPage && $username !== null): ?>
                    <a href="admin" class="btn panel-access">
                        <span class="panel-access-icon" aria-hidden="true"><i class="fa-solid fa-table-columns"></i></span>
                        <span>Panel pakar</span>
                        <i class="fa-solid fa-arrow-right panel-access-arrow" aria-hidden="true"></i>
                    </a>
                <?php else: ?>
                    <a href="bantuan" class="btn icon-button icon-button--plain" aria-label="Bantuan" title="Bantuan"><i class="fa-solid fa-circle-question" aria-hidden="true"></i></a>
                <?php endif; ?>
            </div>
        </header>
        <main class="main-content" id="main-content" tabindex="-1">
            <?php if ($module !== 'password' && $errors->any()): ?>
                <div class="alert alert-danger" role="alert"><?= e($errors->first()) ?></div>
            <?php endif; ?>
            <?php if ($module !== 'password' && session('status')): ?>
                <div class="alert alert-success" role="status"><?= e(session('status')) ?></div>
            <?php endif; ?>
            <?php if ($isAdminPage && $module !== 'password'): ?>
                <header class="page-heading"><div><h1><?= e($pageTitle) ?></h1></div></header>
                <section class="panel" aria-label="<?= e($pageTitle) ?>">
                    <div class="panel-body legacy-data" tabindex="0">
                        <?php require __DIR__.'/legacy/fungsi_alert.php'; ?>
                        <?php require $moduleView; ?>
                    </div>
                </section>
            <?php else: ?>
                <?php require $moduleView; ?>
            <?php endif; ?>
        </main>
        <?php if (!$isAdminPage): ?>
            <footer class="app-footer">
                <span>Chirex · <a href="tentang">Fajar Januriawan</a></span>
                <button class="btn td-button td-button--secondary" type="button" data-bs-toggle="modal" data-bs-target="#modalForm">
                    <i class="fa-solid fa-envelope" aria-hidden="true"></i> Kontak kami
                </button>
            </footer>
        <?php endif; ?>
    </div>
<?php endif; ?>
<?php if (!$isAdminPage) require __DIR__.'/contact-modal.php'; ?>
</body>
</html>
