<?php

use App\LegacyContent;
use Illuminate\Support\Facades\DB;

$articles = DB::table('post')->orderBy('kode_post')->get();
$sections = [
    'detail' => ['Detail', 'det_post', 'book-open'],
    'saran' => ['Saran', 'srn_post', 'clipboard-list'],
];
?>
<header class="page-heading">
    <div>
        <h1>Keterangan penyakit</h1>
        <p>Baca penjelasan dan saran penanganan untuk penyakit ayam yang tercatat di Chirex.</p>
    </div>
</header>
<?php if ($articles->isEmpty()): ?>
    <section class="panel article-empty">
        <span class="stat-icon" aria-hidden="true"><i class="fa-solid fa-book-open"></i></span>
        <h2>Belum ada keterangan penyakit</h2>
    </section>
<?php else: ?>
    <div class="article-grid">
        <?php foreach ($articles as $index => $article): ?>
            <?php
            $hasSubtitle = preg_match('/^(.+?)\s*\((.+)\)\s*$/u', $article->nama_post, $titleParts);
            $image = $article->gambar ? 'gambar/'.rawurlencode($article->gambar) : 'gambar/noimage.png';
            ?>
            <article class="panel article-card">
                <img class="article-cover" src="<?= e($image) ?>" width="358" height="184" alt="" loading="<?= $index < 2 ? 'eager' : 'lazy' ?>">
                <div class="article-copy">
                    <div>
                        <h2><?= e($hasSubtitle ? $titleParts[1] : $article->nama_post) ?></h2>
                        <?php if ($hasSubtitle): ?>
                            <p class="article-subtitle"><?= e($titleParts[2]) ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="article-actions">
                        <?php foreach ($sections as $key => [$label, $column, $icon]): ?>
                            <button type="button" class="btn td-button td-button--<?= $key === 'detail' ? 'primary' : 'secondary' ?>" data-bs-toggle="modal" data-bs-target="#article-<?= e($article->kode_post.'-'.$key) ?>">
                                <i class="fa-solid fa-<?= e($icon) ?>" aria-hidden="true"></i><?= e($label) ?><span class="visually-hidden"> <?= e($article->nama_post) ?></span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <?php foreach ($articles as $article): ?>
        <?php foreach ($sections as $key => [$label, $column]): ?>
            <?php $dialogId = 'article-'.$article->kode_post.'-'.$key; ?>
            <div class="modal fade article-modal" id="<?= e($dialogId) ?>" tabindex="-1" aria-labelledby="<?= e($dialogId) ?>-title">
                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg modal-fullscreen-sm-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div>
                                <p class="article-subtitle"><?= $key === 'detail' ? 'Detail penyakit' : 'Saran penanganan' ?></p>
                                <h2 class="modal-title h5" id="<?= e($dialogId) ?>-title"><?= e($article->nama_post) ?></h2>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body article-detail"><?= LegacyContent::withLocalImages($article->{$column}) ?></div>
                        <div class="modal-footer">
                            <button type="button" class="btn td-button td-button--secondary" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endforeach; ?>
<?php endif; ?>
