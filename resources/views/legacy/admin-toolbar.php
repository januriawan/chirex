<div class="admin-toolbar">
    <form method="post" action="<?= e($module) ?>" class="admin-search">
        <?= $csrfField ?>
        <div>
            <label class="form-label" for="admin-keyword">Cari <?= e(strtolower($pageTitle)) ?></label>
            <input class="form-control" id="admin-keyword" type="search" name="keyword" value="<?= e($keyword) ?>" placeholder="Ketik kata kunci" required>
        </div>
        <button class="btn td-button td-button--secondary" type="submit">Cari</button>
        <?php if ($keyword !== ''): ?>
            <a class="btn td-button td-button--secondary" href="<?= e($module) ?>">Hapus pencarian</a>
        <?php endif; ?>
    </form>
    <a class="btn td-button td-button--primary" href="<?= e($module.'/tambah'.$module) ?>">Tambah <?= e(strtolower($pageTitle)) ?></a>
</div>
