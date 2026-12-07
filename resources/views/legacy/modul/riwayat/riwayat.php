<?php

use Illuminate\Support\Facades\DB;

$limit = 15;
$historyQuery = DB::table('hasil')
    ->leftJoin('penyakit', 'hasil.hasil_id', '=', 'penyakit.kode_penyakit')
    ->where('hasil.hasil_id', '>', 0);
$total = $historyQuery->count();
$pages = max(1, (int) ceil($total / $limit));
$page = min($pages, intdiv($offset, $limit) + 1);
$history = $historyQuery->orderBy('hasil.id_hasil')
    ->forPage($page, $limit)
    ->get(['hasil.id_hasil', 'hasil.tanggal', 'hasil.hasil_nilai', 'penyakit.nama_penyakit']);
$summary = DB::table('hasil')
    ->leftJoin('penyakit', 'hasil.hasil_id', '=', 'penyakit.kode_penyakit')
    ->where('hasil.hasil_id', '>', 0)
    ->selectRaw('hasil.hasil_id, penyakit.nama_penyakit, count(*) as total')
    ->groupBy('hasil.hasil_id', 'penyakit.nama_penyakit')
    ->orderByDesc('total')
    ->get();
?>
<header class="page-heading">
    <h1>Riwayat konsultasi</h1>
    <p>Buka kembali hasil diagnosis yang tersimpan.</p>
</header>
<?php if ($history->isEmpty()): ?>
    <p class="surface empty-state">Belum ada hasil diagnosis. <a href="diagnosa">Mulai diagnosis</a>.</p>
<?php else: ?>
    <div class="history-grid">
        <section class="surface" aria-label="Daftar hasil diagnosis">
            <div class="table-responsive" tabindex="0" role="region" aria-label="Tabel riwayat konsultasi">
                <table class="table history-table mb-0 align-middle">
                    <thead><tr>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Penyakit</th>
                        <th scope="col">Nilai CF</th>
                        <th scope="col"><span class="visually-hidden">Tindakan</span></th>
                    </tr></thead>
                    <tbody>
                    <?php foreach ($history as $row): ?>
                        <tr>
                            <td class="history-date"><?= e($row->tanggal) ?></td>
                            <td class="history-name"><?= e($row->nama_penyakit ?? 'Penyakit tidak tersedia') ?></td>
                            <td><span class="history-score-label" aria-hidden="true">Nilai CF </span><?= e($row->hasil_nilai) ?></td>
                            <td><a class="btn btn-outline-primary" href="riwayat-detail/<?= e($row->id_hasil) ?>">Lihat hasil<span class="visually-hidden"> <?= e($row->id_hasil) ?></span></a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php if ($pages > 1): ?>
                <nav aria-label="Halaman riwayat">
                    <ul class="pagination">
                        <?php for ($number = 1; $number <= $pages; $number++): ?>
                            <li class="page-item<?= $number === $page ? ' active' : '' ?>">
                                <a class="page-link" href="riwayat?offset=<?= ($number - 1) * $limit ?>"<?= $number === $page ? ' aria-current="page"' : '' ?>><?= $number ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </section>
        <section class="surface history-summary" aria-labelledby="history-summary-title">
            <h2 id="history-summary-title">Diagnosis per penyakit</h2>
            <ul class="history-stats">
                <?php foreach ($summary as $item): ?>
                    <li>
                        <label for="disease-<?= e($item->hasil_id) ?>">
                            <?= e($item->nama_penyakit ?? 'Penyakit tidak tersedia') ?> <strong><?= e($item->total) ?></strong>
                        </label>
                        <meter id="disease-<?= e($item->hasil_id) ?>" value="<?= e($item->total) ?>" max="<?= e($total) ?>"></meter>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    </div>
<?php endif; ?>
