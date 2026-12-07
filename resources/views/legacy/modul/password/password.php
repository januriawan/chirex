<?php
$passwordFields = [
    'current_password' => ['Kata sandi saat ini', 'current-password', 'lock', 'kata sandi saat ini'],
    'password' => ['Kata sandi baru', 'new-password', 'key', 'kata sandi baru'],
    'password_confirmation' => ['Ulangi kata sandi baru', 'new-password', 'check', 'konfirmasi kata sandi baru'],
];
?>
<div class="password-page">
    <header class="page-heading">
        <div>
            <h1 id="password-heading">Ubah kata sandi</h1>
            <p>Masukkan kata sandi saat ini, lalu ketik kata sandi baru dua kali.</p>
        </div>
    </header>
    <form class="panel password-panel" method="post" action="password" aria-labelledby="password-heading" data-pending="Menyimpan…">
        <?= $csrfField ?>
        <div class="password-account">
            <span class="stat-icon" aria-hidden="true"><i class="fa-solid fa-shield-halved"></i></span>
            <div>
                <span>Akun pakar</span>
                <strong><?= e($username) ?></strong>
            </div>
        </div>

        <div class="password-fields">
            <?php if (session('status')): ?>
                <div class="alert alert-success password-status" role="status">
                    <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                    <?= e(session('status')) ?>
                </div>
            <?php endif; ?>
            <?php foreach ($passwordFields as $name => [$label, $autocomplete, $icon, $toggleLabel]): ?>
                <?php $error = $errors->first($name); ?>
                <div class="field">
                    <label for="<?= $name ?>"><?= $label ?></label>
                    <div class="signin-input signin-password">
                        <i class="fa-solid fa-<?= $icon ?> signin-input-icon" aria-hidden="true"></i>
                        <input class="form-control<?= $error ? ' is-invalid' : '' ?>" type="password" id="<?= $name ?>" name="<?= $name ?>"
                            autocomplete="<?= $autocomplete ?>" required<?= $error ? ' aria-invalid="true" aria-describedby="'.$name.'-error"' : '' ?>>
                        <button type="button" class="signin-password-toggle" data-password-toggle="<?= $toggleLabel ?>"
                            aria-controls="<?= $name ?>" aria-label="Tampilkan <?= $toggleLabel ?>" hidden>
                            <i class="fa-solid fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                    <?php if ($error): ?>
                        <p class="invalid-feedback d-block" id="<?= $name ?>-error" role="alert"><?= e($error) ?></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="password-actions">
            <button class="btn td-button td-button--primary" type="submit">
                <i class="fa-solid fa-check" aria-hidden="true"></i>
                <span data-submit-label>Simpan kata sandi</span>
            </button>
        </div>
    </form>
</div>
