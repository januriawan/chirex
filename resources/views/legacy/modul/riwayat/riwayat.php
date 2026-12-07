<?php

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

$limit = 15;
$historyQuery = DB::table('hasil')
    ->leftJoin('penyakit', 'hasil.hasil_id', '=', 'penyakit.kode_penyakit')
    ->where('hasil.hasil_id', '>', 0);
$total = $historyQuery->count();
$pages = max(1, (int) ceil($total / $limit));
$page = min($pages, intdiv($offset, $limit) + 1);
$first = ($page - 1) * $limit + 1;
$history = $historyQuery->orderBy('hasil.id_hasil')
    ->forPage($page, $limit)
    ->get(['hasil.id_hasil', 'hasil.tanggal', 'hasil.hasil_nilai', 'penyakit.nama_penyakit']);
$summary = DB::table('hasil')
    ->leftJoin('penyakit', 'hasil.hasil_id', '=', 'penyakit.kode_penyakit')
    ->where('hasil.hasil_id', '>', 0)
    ->selectRaw('hasil.hasil_id, penyakit.nama_penyakit, count(*) as total')
    ->groupBy('hasil.hasil_id', 'penyakit.nama_penyakit')
    ->orderByDesc('total')
    ->orderBy('hasil.hasil_id')
    ->get();
$summaryTotal = $summary->sum('total');
$chartColors = [
    '#2855e8', '#008779', '#c77c12', '#874bb9', '#c34f76', '#165697', '#5b8231',
    '#c05432', '#467aab', '#9c641b', '#3b826b', '#6772be', '#a83f41',
];
$chartStops = [];
$cumulative = 0;
foreach ($summary as $index => $item) {
    $start = number_format($cumulative / $summaryTotal * 100, 6, '.', '');
    $cumulative += $item->total;
    $end = number_format($cumulative / $summaryTotal * 100, 6, '.', '');
    $color = $chartColors[$index % count($chartColors)];
    $chartStops[] = "{$color} {$start}% {$end}%";
}
?>
<header class="page-heading">
    <div>
        <h1>Riwayat konsultasi</h1>
        <p>Buka kembali hasil diagnosis yang tersimpan.</p>
    </div>
</header>
<?php if ($history->isEmpty()): ?>
    <section class="panel history-empty">
        <span class="stat-icon" aria-hidden="true"><i class="fa-solid fa-clock-rotate-left"></i></span>
        <h2>Belum ada hasil diagnosis</h2>
        <a class="btn td-button td-button--primary" href="diagnosa">Mulai diagnosis</a>
    </section>
<?php else: ?>
    <div class="history-grid">
        <section class="panel history-records" aria-labelledby="history-list-title">
            <header class="panel-heading">
                <div>
                    <h2 id="history-list-title">Daftar hasil diagnosis</h2>
                    <p><?= e(number_format($first, 0, ',', '.')) ?> sampai <?= e(number_format($first + $history->count() - 1, 0, ',', '.')) ?> dari <?= e(number_format($total, 0, ',', '.')) ?> hasil</p>
                </div>
            </header>
            <div class="table-responsive" tabindex="0" role="region" aria-label="Tabel riwayat konsultasi">
                <table class="table history-table mb-0 align-middle">
                    <thead><tr>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Hasil diagnosis</th>
                        <th scope="col">Nilai CF</th>
                        <th scope="col"><span class="visually-hidden">Tindakan</span></th>
                    </tr></thead>
                    <tbody>
                    <?php foreach ($history as $row): ?>
                        <?php
                        $rawDate = (string) $row->tanggal;
                        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $rawDate);
                        $date = $parsed && $parsed->format('Y-m-d H:i:s') === $rawDate
                            ? CarbonImmutable::instance($parsed)->locale('id')
                            : null;
                        ?>
                        <tr>
                            <td class="history-date">
                                <?php if ($date): ?>
                                    <time datetime="<?= e($date->format(DATE_ATOM)) ?>">
                                        <span><?= e($date->translatedFormat('j M Y')) ?></span>
                                        <span class="history-time"><?= e($date->format('H:i')) ?></span>
                                    </time>
                                <?php else: ?>
                                    <?= e($rawDate ?: 'Tanggal tidak tersedia') ?>
                                <?php endif; ?>
                            </td>
                            <td class="history-name"><?= e($row->nama_penyakit ?? 'Penyakit tidak tersedia') ?></td>
                            <td class="history-score-cell">
                                <span class="history-score">
                                    <span class="history-score-label" aria-hidden="true">CF</span>
                                    <?= e(is_numeric($row->hasil_nilai) ? number_format((float) $row->hasil_nilai * 100, 2, ',', '.').'%' : 'Tidak tersedia') ?>
                                </span>
                            </td>
                            <td class="history-action">
                                <a class="btn td-button td-button--secondary" href="riwayat-detail/<?= e($row->id_hasil) ?>">
                                    <i class="fa-solid fa-eye" aria-hidden="true"></i>Lihat hasil<span class="visually-hidden"> <?= e($row->id_hasil) ?></span>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php if ($pages > 1): ?>
                <nav class="history-pages" aria-label="Halaman riwayat">
                    <ul class="pagination">
                        <?php if ($page > 1): ?>
                            <li class="page-item"><a class="page-link" href="riwayat?offset=<?= ($page - 2) * $limit ?>" aria-label="Halaman sebelumnya"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></a></li>
                        <?php endif; ?>
                        <?php for ($number = max(1, $page - 2); $number <= min($pages, $page + 2); $number++): ?>
                            <li class="page-item<?= $number === $page ? ' active' : '' ?>">
                                <a class="page-link" href="riwayat?offset=<?= ($number - 1) * $limit ?>"<?= $number === $page ? ' aria-current="page"' : '' ?>><?= $number ?></a>
                            </li>
                        <?php endfor; ?>
                        <?php if ($page < $pages): ?>
                            <li class="page-item"><a class="page-link" href="riwayat?offset=<?= $page * $limit ?>" aria-label="Halaman berikutnya"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </section>
        <?php if ($summaryTotal > 0): ?>
        <section class="panel history-summary" aria-labelledby="history-summary-title">
            <header class="panel-heading">
                <div>
                    <h2 id="history-summary-title">Diagnosis per penyakit</h2>
                    <p>Distribusi hasil diagnosis yang tersimpan</p>
                </div>
                <span class="stat-icon" aria-hidden="true"><i class="fa-solid fa-chart-pie"></i></span>
            </header>
            <div class="panel-body">
                <div class="history-donut" style="--history-segments: <?= e(implode(', ', $chartStops)) ?>">
                    <div class="history-donut-center">
                        <strong><?= e(number_format($summaryTotal, 0, ',', '.')) ?></strong>
                        <span>Total hasil</span>
                    </div>
                </div>
                <ul class="history-stats" aria-label="Legenda diagram diagnosis">
                    <?php foreach ($summary as $index => $item): ?>
                        <li style="--history-series: <?= e($chartColors[$index % count($chartColors)]) ?>">
                            <div class="history-legend-row">
                                <span class="history-legend-color" aria-hidden="true"></span>
                                <span><?= e($item->nama_penyakit ?? 'Penyakit tidak tersedia') ?></span>
                                <strong><?= e($item->total) ?><span class="visually-hidden"> hasil</span></strong>
                            </div>
                            <meter value="<?= e($item->total) ?>" max="<?= e($summaryTotal) ?>" aria-hidden="true"></meter>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>
        <?php endif; ?>
    </div>
<?php endif; ?>
