<title>Detail Riwayat - Chirexs 1.0</title>
<?php

$history = \Illuminate\Support\Facades\DB::table('hasil')->where('id_hasil', $id)->first();
abort_unless($history, 404);
$arcolor = ['#ffffff', '#cc66ff', '#019AFF', '#00CBFD', '#00FEFE', '#A4F804', '#FFFC00', '#FDCD01', '#FD9A01', '#FB6700'];
$arkondisitext = \Illuminate\Support\Facades\DB::table('kondisi')->pluck('kondisi', 'id');
$diseases = \Illuminate\Support\Facades\DB::table('penyakit')->get()->keyBy('kode_penyakit');
$argejala = unserialize($history->gejala, ['allowed_classes' => false]) ?: [];
$arpenyakit = unserialize($history->penyakit, ['allowed_classes' => false]) ?: [];
$primary = $diseases->get($history->hasil_id);
$gambar = $primary && $primary->gambar ? 'gambar/penyakit/'.$primary->gambar : 'gambar/noimage.png';

  echo "<div class='content'>
	<h2 class='text text-primary'>Hasil Diagnosis &nbsp;&nbsp;<button id='print' onClick='window.print();' data-toggle='tooltip' data-placement='right' title='Klik tombol ini untuk mencetak hasil diagnosa'><i class='fa fa-print'></i> Cetak</button> </h2>
		  <hr><table class='table table-bordered table-striped diagnosa'> 
          <th width=8%>No</th>
          <th width=10%>Kode</th>
          <th>Gejala yang dialami (keluhan)</th>
          <th width=20%>Pilihan</th>
          </tr>";
  $ig = 0;
  foreach ($argejala as $key => $value) {
    $kondisi = $value;
    $ig++;
    $gejala = $key;
    $sql4 = \Illuminate\Support\Facades\DB::select("SELECT * FROM gejala where kode_gejala = ?", [$key]);
    $r4 = (array) ($sql4[0] ?? null);
    echo '<tr><td>' . $ig . '</td>';
    echo '<td>G' . str_pad($key, 3, '0', STR_PAD_LEFT) . '</td>';
    echo '<td><span class="hasil text text-primary">' . e($r4['nama_gejala'] ?? 'Gejala tidak tersedia') . "</span></td>";
    echo '<td><span class="kondisipilih" style="color:' . ($arcolor[$kondisi] ?? '') . '">' . e($arkondisitext[$kondisi] ?? '') . "</span></td></tr>";
  }
  echo "</table><div class='well well-small'><img class='card-img-top img-bordered-sm' style='float:right; margin-left:15px;' src='" . e($gambar) . "' height=200><h3>Hasil Diagnosa</h3>";
  echo "<div class='callout callout-default'>Jenis penyakit yang diderita adalah <b><h3 class='text text-success'>" . e($primary->nama_penyakit ?? 'Penyakit tidak tersedia') . "</b> / " . round((float) $history->hasil_nilai * 100, 2) . " % (" . e($history->hasil_nilai) . ")<br></h3>";
  echo "</div></div><div class='box box-info box-solid'><div class='box-header with-border'><h3 class='box-title'>Detail</h3></div><div class='box-body'><h4>";
  echo $primary->det_penyakit ?? '';
  echo "</h4></div></div>
          <div class='box box-warning box-solid'><div class='box-header with-border'><h3 class='box-title'>Saran</h3></div><div class='box-body'><h4>";
  echo $primary->srn_penyakit ?? '';
  echo "</h4></div></div>
          <div class='box box-danger box-solid'><div class='box-header with-border'><h3 class='box-title'>Kemungkinan lain:</h3></div><div class='box-body'><h4>";
  foreach ($arpenyakit as $code => $score) {
    $other = $diseases->get($code);
    if ($code != $history->hasil_id && $other) {
      echo "<h4><i class='fa fa-caret-square-o-right'></i> ".e($other->nama_penyakit)." / ".round((float) $score * 100, 2)." % (".e($score).")</h4>";
    }
  }
  echo "</div></div>
		  </div>";
?>