<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#2855e8">
<title><?= e($pageTitle) ?> | Chirex</title>
<link rel="icon" href="<?= e(asset('favicon.png')) ?>?v=3" type="image/png" sizes="128x128">
<link rel="stylesheet" href="<?= e(asset('aset/bootstrap-5.3.9/bootstrap.min.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('aset/sami-admin/assets/css/vendor-icons.min.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('aset/sami-admin/assets/css/design-system.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('aset/sami-admin/assets/css/admin.css')) ?>">
<?php if ($standalone): ?>
    <link rel="stylesheet" href="<?= e(asset('aset/sami-admin/assets/css/kit.css')) ?>">
<?php endif; ?>
<link rel="stylesheet" href="<?= e(asset('css/chirex-admin.css')) ?>?v=2">
