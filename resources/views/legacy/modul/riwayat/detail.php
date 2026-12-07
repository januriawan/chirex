<?php

use App\LegacyContent;
use Carbon\CarbonImmutable;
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
$rawDate = (string) $history->tanggal;
$parsed = DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $rawDate);
$date = $parsed && $parsed->format('Y-m-d H:i:s') === $rawDate
    ? CarbonImmutable::instance($parsed)->locale('id')
    : null;
$percentage = static fn ($score): ?float => is_numeric($score) ? round((float) $score * 100, 2) : null;
$scoreBand = static fn (?float $percent): string => match (true) {
    $percent === null => 'unavailable',
    $percent >= 70 => 'high',
    $percent >= 40 => 'medium',
    default => 'low',
};
$formatPercent = static fn (?float $percent): string => $percent === null
    ? 'Tidak tersedia'
    : rtrim(rtrim(number_format($percent, 2, ',', '.'), '0'), ',').'%';
$primaryPercent = $percentage($history->hasil_nilai);
?>
<div class="result-page">
    <header class="page-heading result-heading">
        <div>
            <h1>Hasil diagnosis</h1>
            <p class="result-date">
                <i class="fa-solid fa-calendar-days" aria-hidden="true"></i>
                <?php if ($date): ?>
                    <time datetime="<?= e($date->format(DATE_ATOM)) ?>"><?= e($date->translatedFormat('j F Y, H:i')) ?></time>
                <?php else: ?>
                    <?= e($rawDate ?: 'Tanggal tidak tersedia') ?>
                <?php endif; ?>
            </p>
        </div>
        <div class="result-actions no-print">
            <a class="btn td-button td-button--secondary" href="riwayat"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Kembali ke riwayat</a>
            <button class="btn td-button td-button--primary" type="button" onclick="window.print()"><i class="fa-solid fa-print" aria-hidden="true"></i> Cetak hasil</button>
        </div>
    </header>
    <section class="surface result-primary" aria-labelledby="result-name">
        <div class="result-identity">
            <?php if ($primary && $primary->gambar): ?>
                <img src="gambar/penyakit/<?= e(rawurlencode($primary->gambar)) ?>" width="144" height="108" alt="">
            <?php endif; ?>
            <div>
                <p>Kemungkinan utama</p>
                <h2 id="result-name"><?= e($primary->nama_penyakit ?? 'Penyakit tidak tersedia') ?></h2>
            </div>
        </div>
        <div class="result-rating" data-score-band="<?= $scoreBand($primaryPercent) ?>">
            <span>Certainty Factor</span>
            <strong class="result-percentage"><?= e($formatPercent($primaryPercent)) ?></strong>
            <?php if ($primaryPercent !== null): ?>
                <meter min="0" max="100" value="<?= e($primaryPercent) ?>" aria-hidden="true"></meter>
                <span class="result-raw-score">CF <?= e($history->hasil_nilai) ?></span>
            <?php endif; ?>
        </div>
    </section>

    <div class="result-evidence">
        <section class="surface result-section" aria-labelledby="selected-symptoms">
            <h2 id="selected-symptoms"><i class="fa-solid fa-list-check" aria-hidden="true"></i> Gejala yang dipilih</h2>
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

        <?php if ($alternatives): ?>
            <section class="surface result-section" aria-labelledby="result-alternatives">
                <h2 id="result-alternatives"><i class="fa-solid fa-chart-simple" aria-hidden="true"></i> Kemungkinan lain</h2>
                <ul class="result-alternatives">
                <?php foreach ($alternatives as $code => $score): ?>
                    <?php $percent = $percentage($score); ?>
                    <li>
                        <span><?= e($diseases[$code]->nama_penyakit) ?></span>
                        <strong class="result-score-badge" data-score-band="<?= $scoreBand($percent) ?>"><?= e($formatPercent($percent)) ?></strong>
                    </li>
                <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>
    </div>

    <?php if ($primary): ?>
        <section class="surface result-section" aria-labelledby="result-disease-detail">
            <h2 id="result-disease-detail"><i class="fa-solid fa-file-medical" aria-hidden="true"></i> Detail penyakit</h2>
            <div class="result-prose"><?= LegacyContent::withLocalImages($primary->det_penyakit) ?></div>
        </section>
        <section class="surface result-section" aria-labelledby="result-advice">
            <h2 id="result-advice"><i class="fa-solid fa-shield-heart" aria-hidden="true"></i> Saran penanganan</h2>
            <div class="result-prose"><?= LegacyContent::withLocalImages($primary->srn_penyakit) ?></div>
        </section>
    <?php endif; ?>
</div>
