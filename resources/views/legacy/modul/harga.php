<?php

use Illuminate\Support\Facades\Cache;

require_once dirname(__DIR__).'/simple_html_dom.php';

$sources = [
    'telur' => ['Telur ayam ras', 'https://arboge.com/harga-telur-ayam-ras-hari-ini/'],
    'broiler' => ['Ayam broiler', 'https://arboge.com/harga-ayam-broiler-hari-ini/'],
    'anakan' => ['Anakan ayam dan bebek', 'https://arboge.com/harga-doc-hari-ini/'],
    'pakan' => ['Pakan', 'https://arboge.com/harga-pakan/'],
];
$responses = [];
$requests = [];
$network = function_exists('curl_multi_init') ? curl_multi_init() : null;
foreach ($sources as $key => [$label, $source]) {
    $responses[$key] = Cache::get('price-source:'.$key);
    if ($responses[$key] !== null || !$network) {
        continue;
    }
    $request = curl_init($source);
    curl_setopt_array($request, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 3,
        CURLOPT_FAILONERROR => true,
        CURLOPT_MAXFILESIZE => MAX_FILE_SIZE,
    ]);
    if (PHP_OS_FAMILY === 'Darwin') {
        // Avoid the macOS NAT64 resolver crash in forked Herd PHP workers.
        curl_setopt($request, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
    }
    curl_multi_add_handle($network, $request);
    $requests[$key] = $request;
}
if ($network) {
    if ($requests) {
        do {
            $state = curl_multi_exec($network, $running);
            if ($state === CURLM_OK && $running) {
                curl_multi_select($network, 0.25);
            }
        } while ($state === CURLM_OK && $running);
    }
    foreach ($requests as $key => $request) {
        $body = curl_multi_getcontent($request);
        $responses[$key] = curl_errno($request) === 0 && $body ? $body : '';
        Cache::put('price-source:'.$key, $responses[$key], $responses[$key] ? 900 : 30);
        curl_multi_remove_handle($network, $request);
        curl_close($request);
    }
    curl_multi_close($network);
}
?>
<header class="page-heading">
    <h1>Info harga unggas</h1>
    <p>Harga rujukan yang dipublikasikan oleh Ardhi Borneo Gemilang.</p>
</header>
<div class="nav nav-tabs price-nav" role="tablist" aria-label="Kategori harga">
    <?php foreach ($sources as $key => [$label]): ?>
        <?php $active = $key === 'telur'; ?>
        <button class="nav-link<?= $active ? ' active' : '' ?>" type="button" role="tab" id="price-<?= e($key) ?>-tab" data-bs-toggle="tab" data-bs-target="#price-<?= e($key) ?>" aria-selected="<?= $active ? 'true' : 'false' ?>" aria-controls="price-<?= e($key) ?>"><?= e($label) ?></button>
    <?php endforeach; ?>
</div>
<div class="tab-content">
    <?php foreach ($sources as $key => [$label, $source]): ?>
        <?php
        $document = $responses[$key] ? str_get_html($responses[$key]) : false;
        $article = $document ? $document->find('.entry-content', 0) : null;
        $tables = $article ? $article->find('table') : [];
        ?>
        <section class="tab-pane surface price-pane<?= $key === 'telur' ? ' active show' : '' ?>" id="price-<?= e($key) ?>" role="tabpanel" aria-labelledby="price-<?= e($key) ?>-tab" tabindex="0">
            <h2><?= e($label) ?></h2>
            <p><a href="<?= e($source) ?>" target="_blank" rel="noopener">Lihat tanggal dan keterangan di situs sumber</a></p>
            <?php if (!$tables): ?>
                <p class="mb-0">Tabel harga belum tersedia di Chirex. Gunakan tautan sumber untuk melihat publikasi harga.</p>
            <?php endif; ?>
            <?php foreach ($tables as $table): ?>
                <div class="table-responsive" tabindex="0" role="region" aria-label="Tabel harga <?= e($label) ?>">
                    <table class="table table-bordered align-middle">
                        <?php foreach ($table->find('tr') as $row): ?>
                            <tr>
                            <?php foreach ($row->children() as $cell): ?>
                                <?php if ($cell->tag === 'th' || $cell->tag === 'td'): ?>
                                    <<?= $cell->tag ?> rowspan="<?= max(1, (int) $cell->rowspan) ?>" colspan="<?= max(1, (int) $cell->colspan) ?>">
                                        <?= e(html_entity_decode(trim($cell->plaintext), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?>
                                    </<?= $cell->tag ?>>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            <?php endforeach; ?>
        </section>
        <?php if ($document) $document->clear(); ?>
    <?php endforeach; ?>
</div>
