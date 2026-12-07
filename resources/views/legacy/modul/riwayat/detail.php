<?php

use App\LegacyContent;
use Illuminate\Support\Facades\DB;

$history = DB::table('hasil')->where('id_hasil', $id)->first();
abort_unless($history, 404);

$conditions = DB::table('kondisi')->pluck('kondisi', 'id');
$diseases = DB::table('penyakit')->get()->keyBy('kode_penyakit');
$selectedSymptoms = unserialize($history->gejala, ['allowed_classes' => false]) ?: [];
$scores = unserialize($history->penyakit, ['allowed_classes' => false]) ?: [];
$symptoms = DB::table('gejala')->whereIn('kode_gejala', array_keys($selectedSymptoms))->pluck('nama_gejala', 'kode_gejala');
$primary = $diseases->get($history->hasil_id);
$alternatives = array_intersect_key($scores, $diseases->all());
unset($alternatives[$history->hasil_id]);
?>
<header class="page-heading result-heading">
    <div>
        <h1>Hasil diagnosis</h1>
        <p><?= e($history->tanggal) ?></p>
    </div>
    <button class="btn btn-outline-primary no-print" type="button" onclick="window.print()"><i class="fa-solid fa-print" aria-hidden="true"></i> Cetak hasil</button>
</header>
<section class="surface result-primary" aria-labelledby="result-name">
    <?php if ($primary && $primary->gambar): ?>
        <img src="gambar/penyakit/<?= e(rawurlencode($primary->gambar)) ?>" width="144" height="108" alt="">
    <?php endif; ?>
    <div>
        <p>Kemungkinan utama</p>
        <h2 id="result-name"><?= e($primary->nama_penyakit ?? 'Penyakit tidak tersedia') ?></h2>
        <p class="result-score">Certainty Factor <?= e(round((float) $history->hasil_nilai * 100, 2)) ?>% (<?= e($history->hasil_nilai) ?>)</p>
    </div>
</section>

<section class="surface result-section" aria-labelledby="selected-symptoms">
    <h2 id="selected-symptoms">Gejala yang dipilih</h2>
    <?php if ($selectedSymptoms): ?>
        <table class="table align-middle">
            <thead><tr><th scope="col">Gejala</th><th scope="col">Tingkat kepastian</th></tr></thead>
            <tbody>
            <?php foreach ($selectedSymptoms as $code => $condition): ?>
                <tr>
                    <td><?= e($symptoms[$code] ?? 'Gejala tidak tersedia') ?></td>
                    <td><?= e($conditions[$condition] ?? 'Tidak tersedia') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Rincian gejala tidak tersedia untuk hasil ini.</p>
    <?php endif; ?>
</section>

<?php if ($primary): ?>
    <section class="surface result-section">
        <h2>Detail penyakit</h2>
        <?= LegacyContent::withLocalImages($primary->det_penyakit) ?>
    </section>
    <section class="surface result-section">
        <h2>Saran penanganan</h2>
        <?= LegacyContent::withLocalImages($primary->srn_penyakit) ?>
    </section>
<?php endif; ?>
<?php if ($alternatives): ?>
    <section class="surface result-section">
        <h2>Kemungkinan lain</h2>
        <ul class="mb-0">
        <?php foreach ($alternatives as $code => $score): ?>
            <li><?= e($diseases[$code]->nama_penyakit) ?> · <?= e(round((float) $score * 100, 2)) ?>%</li>
        <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>
<a class="btn btn-outline-primary no-print" href="riwayat">Kembali ke riwayat</a>
