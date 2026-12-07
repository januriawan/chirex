<?php

use App\LegacyContent;
use Illuminate\Support\Facades\DB;

$articles = DB::table('post')->orderBy('kode_post')->get();
$sections = ['detail' => ['Detail', 'det_post'], 'saran' => ['Saran', 'srn_post']];
?>
<header class="page-heading">
    <h1>Keterangan penyakit</h1>
    <p>Baca penjelasan dan saran penanganan untuk penyakit ayam yang tercatat di Chirex.</p>
</header>
<?php if ($articles->isEmpty()): ?>
    <p class="surface empty-state">Belum ada keterangan penyakit.</p>
<?php else: ?>
    <div class="article-grid">
        <?php foreach ($articles as $article): ?>
            <article class="surface article-card">
                <?php if ($article->gambar): ?>
                    <img src="gambar/<?= e(rawurlencode($article->gambar)) ?>" width="320" height="180" alt="" loading="lazy">
                <?php endif; ?>
                <div class="article-copy">
                    <h2><?= e($article->nama_post) ?></h2>
                    <div class="article-actions">
                        <?php foreach ($sections as $key => [$label]): ?>
                            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#article-<?= e($article->kode_post.'-'.$key) ?>">
                                <?= e($label) ?><span class="visually-hidden"> <?= e($article->nama_post) ?></span>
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
            <div class="modal fade" id="<?= e($dialogId) ?>" tabindex="-1" aria-labelledby="<?= e($dialogId) ?>-title">
                <div class="modal-dialog modal-dialog-scrollable modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title h5" id="<?= e($dialogId) ?>-title"><?= e($label.' '.$article->nama_post) ?></h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body article-detail"><?= LegacyContent::withLocalImages($article->{$column}) ?></div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endforeach; ?>
<?php endif; ?>
