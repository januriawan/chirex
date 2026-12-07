<?php

use Illuminate\Support\Facades\Cache;

require_once dirname(__DIR__).'/simple_html_dom.php';

$sources = [
    'telur' => ['Telur ayam ras', 'https://arboge.com/harga-telur-ayam-ras-hari-ini/', 'egg'],
    'broiler' => ['Ayam broiler', 'https://arboge.com/harga-ayam-broiler-hari-ini/', 'drumstick-bite'],
    'anakan' => ['Anakan ayam dan bebek', 'https://arboge.com/harga-doc-hari-ini/', 'dove'],
    'pakan' => ['Pakan', 'https://arboge.com/harga-pakan/', 'wheat-awn'],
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
    <div>
        <h1>Info harga unggas</h1>
        <p>Bandingkan harga rujukan telur, ayam, anakan, dan pakan dari Ardhi Borneo Gemilang.</p>
    </div>
</header>
<div class="nav nav-tabs panel price-nav" role="tablist" aria-label="Kategori harga">
    <?php foreach ($sources as $key => [$label, $source, $icon]): ?>
        <?php $active = $key === 'telur'; ?>
        <button class="nav-link<?= $active ? ' active' : '' ?>" type="button" role="tab" id="price-<?= e($key) ?>-tab" data-bs-toggle="tab" data-bs-target="#price-<?= e($key) ?>" aria-selected="<?= $active ? 'true' : 'false' ?>" aria-controls="price-<?= e($key) ?>">
            <i class="fa-solid fa-<?= e($icon) ?>" aria-hidden="true"></i> <?= e($label) ?>
        </button>
    <?php endforeach; ?>
</div>
<div class="tab-content">
    <?php foreach ($sources as $key => [$label, $source]): ?>
        <?php
        $document = $responses[$key] ? str_get_html($responses[$key]) : false;
        $article = $document ? $document->find('.entry-content', 0) : null;
        $tables = $article ? $article->find('table') : [];
        ?>
        <section class="tab-pane panel price-pane<?= $key === 'telur' ? ' active show' : '' ?>" id="price-<?= e($key) ?>" role="tabpanel" aria-labelledby="price-<?= e($key) ?>-tab" tabindex="0">
            <header class="panel-heading price-heading">
                <div>
                    <h2><?= e($label) ?></h2>
                    <?php if ($tables): ?>
                        <p class="price-scroll-hint">Geser tabel ke samping untuk melihat semua kolom.</p>
                    <?php endif; ?>
                </div>
                <a class="btn td-button td-button--secondary" href="<?= e($source) ?>" target="_blank" rel="noopener">
                    Buka sumber harga <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                    <span class="visually-hidden">(tab baru)</span>
                </a>
            </header>
            <?php if (!$tables): ?>
                <div class="panel-body price-empty">
                    <span class="stat-icon" aria-hidden="true"><i class="fa-solid fa-table"></i></span>
                    <div>
                        <h3>Tabel harga belum tersedia</h3>
                        <p>Cek publikasi harga melalui tautan sumber di atas.</p>
                    </div>
                </div>
            <?php endif; ?>
            <?php foreach ($tables as $table): ?>
                <?php
                $rows = $table->find('tr');
                $firstCell = isset($rows[0]) ? $rows[0]->children(0) : null;
                $hasHeader = in_array(strtolower(trim($firstCell->plaintext ?? '')), ['wilayah', 'merk'], true);
                $headerRows = $hasHeader ? max(1, (int) $firstCell->rowspan) : 0;
                $sections = ['thead' => array_slice($rows, 0, $headerRows), 'tbody' => array_slice($rows, $headerRows)];
                ?>
                <div class="table-responsive price-table-scroll" tabindex="0" role="region" aria-label="Tabel harga <?= e($label) ?>">
                    <table class="table price-table align-middle mb-0">
                        <?php foreach ($sections as $section => $sectionRows): ?>
                            <?php if (!$sectionRows) continue; ?>
                            <<?= $section ?>>
                            <?php foreach ($sectionRows as $row): ?>
                                <tr>
                                <?php foreach ($row->children() as $cell): ?>
                                    <?php if ($cell->tag !== 'th' && $cell->tag !== 'td') continue; ?>
                                    <?php $tag = $section === 'thead' ? 'th' : $cell->tag; ?>
                                    <<?= $tag ?> rowspan="<?= max(1, (int) $cell->rowspan) ?>" colspan="<?= max(1, (int) $cell->colspan) ?>">
                                        <?= e(html_entity_decode(trim($cell->plaintext), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?>
                                    </<?= $tag ?>>
                                <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                            </<?= $section ?>>
                        <?php endforeach; ?>
                    </table>
                </div>
            <?php endforeach; ?>
        </section>
        <?php if ($document) $document->clear(); ?>
    <?php endforeach; ?>
</div>
