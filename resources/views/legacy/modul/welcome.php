<?php

use Illuminate\Support\Facades\DB;

$statistics = [
    'Gejala tercatat' => ['list-check', DB::table('gejala')->count()],
    'Penyakit ayam' => ['notes-medical', DB::table('penyakit')->count()],
    'Aturan pakar' => ['database', DB::table('basis_pengetahuan')->count()],
    'Admin pakar' => ['users', DB::table('admin')->count()],
];
?>
<section class="home-hero">
    <div class="home-hero-copy">
        <p class="hero-category">Metode Certainty Factor</p>
        <h1>Diagnosis penyakit ayam</h1>
        <p>Pilih gejala yang terlihat pada ayam, lalu lihat kemungkinan penyakit dan saran penanganan dari basis pengetahuan pakar.</p>
        <div class="hero-actions">
            <a class="btn td-button td-button--secondary" href="diagnosa">Mulai diagnosis <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            <a class="btn td-button hero-secondary" href="riwayat">Lihat riwayat</a>
        </div>
    </div>
    <img class="hero-photo" src="aset/banner/ayam-beranda.webp" width="770" height="500" fetchpriority="high" alt="Ayam berbulu putih dengan jengger merah">
</section>

<section class="knowledge" aria-labelledby="knowledge-title">
    <h2 id="knowledge-title">Basis pengetahuan Chirex</h2>
    <dl class="metric-strip knowledge-stats">
        <?php foreach ($statistics as $label => [$icon, $count]): ?>
            <div class="metric">
                <dt class="metric-label"><?= e($label) ?></dt>
                <dd class="metric-value">
                    <span><?= e(number_format($count, 0, ',', '.')) ?></span>
                    <span class="stat-icon" aria-hidden="true"><i class="fa-solid fa-<?= e($icon) ?>"></i></span>
                </dd>
            </div>
        <?php endforeach; ?>
    </dl>
</section>

<section class="home-links" aria-label="Panduan dan referensi">
    <a href="bantuan">
        <span class="stat-icon"><i class="fa-solid fa-circle-question" aria-hidden="true"></i></span>
        <span><strong>Panduan penggunaan</strong><small>Cara memilih gejala dan membaca hasil.</small></span>
        <i class="fa-solid fa-angle-right" aria-hidden="true"></i>
    </a>
    <a href="keterangan">
        <span class="stat-icon"><i class="fa-solid fa-book-open" aria-hidden="true"></i></span>
        <span><strong>Keterangan penyakit</strong><small>Detail penyakit ayam dan saran penanganan.</small></span>
        <i class="fa-solid fa-angle-right" aria-hidden="true"></i>
    </a>
</section>
