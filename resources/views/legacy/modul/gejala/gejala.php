<script type="text/javascript">
function Blank_TextField_Validator()
{
if (text_form.nama_gejala.value == "")
{
   alert("Nama Gejala tidak boleh kosong !");
   text_form.nama_gejala.focus();
   return (false);
}
return (true);
}
-->
</script>
<?php

$aksi="modul/gejala/aksi_gejala.php";
switch($act){
	// Tampil gejala
  default:
  	//jumlah data yang ditampilkan perpage
	$limit = 15;
	if (empty ($offset)) {
		$offset = 0;
	}
  $tampil=\Illuminate\Support\Facades\DB::select("SELECT * FROM gejala ORDER BY kode_gejala");
	require dirname(__DIR__, 2).'/admin-toolbar.php';
		  $baris=count($tampil);
		  
	if ($keyword !== ''){
			$numrows = count(\Illuminate\Support\Facades\DB::select("SELECT * FROM gejala where nama_gejala like ?", ['%'.$keyword.'%']));
			if ($numrows > 0){
				echo "<div class='alert alert-success alert-dismissible'>
                <h4><i class='fa-solid fa-check'></i> Sukses!</h4>
                Gejala yang anda cari di temukan.
              </div>";
				$i = 1;
	echo" <table class='table table-bordered' style='overflow-x=auto' cellpadding='0' cellspacing='0'>
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Gejala</th>
              <th scope='col' class='admin-action-cell'>Aksi</th>
            </tr>
          </thead>
		  <tbody>"; 
	$hasil = \Illuminate\Support\Facades\DB::select("SELECT * FROM gejala where nama_gejala like ?", ['%'.$keyword.'%']);
	$no = 1;
	$counter = 1;
    foreach ($hasil as $r) {
        $r = (array) $r;
	if ($counter % 2 == 0) $warna = "dark";
	else $warna = "light";
       echo "<tr class='".$warna."'>
			 <td align=center>$no</td>
			 <td>$r[nama_gejala]</td>
			 <td class='admin-action-cell'><div class='admin-row-actions'><a class='btn btn-success admin-compact-button' href=gejala/editgejala/$r[kode_gejala]><i class='fa-solid fa-pen-to-square' aria-hidden='true'></i> Ubah</a>
	          <a type='button' class='btn btn-danger admin-compact-button' href=\"JavaScript: confirmIt('Anda yakin akan menghapusnya ?','$aksi?module=gejala&act=hapus&id=$r[kode_gejala]','','','','u','n','Self','Self')\" onMouseOver=\"self.status=''; return true\" onMouseOut=\"self.status=''; return true\"><i class='fa-solid fa-trash' aria-hidden='true'></i> Hapus</a></div></td></tr>";
      $no++;
	  $counter++;
    }
    echo "</tbody></table>";
			}
			else{
				echo "<div class='alert alert-danger alert-dismissible'>
                <h4><i class='fa-solid fa-ban'></i> Gagal!</h4>
                Maaf, Gejala yang anda cari tidak ditemukan , silahkan inputkan dengan benar dan cari kembali.
              </div>";
			}
		}else{
	
	if($baris>0){
	echo" <table class='table table-bordered' style='overflow-x=auto' cellpadding='0' cellspacing='0'>
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Gejala</th>
              <th scope='col' class='admin-action-cell'>Aksi</th>
            </tr>
          </thead>
		  <tbody>
		  "; 
	$hasil = \Illuminate\Support\Facades\DB::select("SELECT * FROM gejala ORDER BY kode_gejala limit ?, ?", [$offset, $limit]);
	$no = 1;
	$no = 1 + $offset;
	$counter = 1;
    foreach ($hasil as $r) {
        $r = (array) $r;
	if ($counter % 2 == 0) $warna = "dark";
	else $warna = "light";
       echo "<tr class='".$warna."'>
			 <td align=center>$no</td>
			 <td>$r[nama_gejala]</td>
			 <td class='admin-action-cell'><div class='admin-row-actions'><a class='btn btn-success admin-compact-button' href=gejala/editgejala/$r[kode_gejala]><i class='fa-solid fa-pen-to-square' aria-hidden='true'></i> Ubah</a>
	          <a type='button' class='btn btn-danger admin-compact-button' href=\"JavaScript: confirmIt('Anda yakin akan menghapusnya ?','$aksi?module=gejala&act=hapus&id=$r[kode_gejala]','','','','u','n','Self','Self')\" onMouseOver=\"self.status=''; return true\" onMouseOut=\"self.status=''; return true\"><i class='fa-solid fa-trash' aria-hidden='true'></i> Hapus</a></div></td></tr>";
      $no++;
	  $counter++;
    }
    echo "</tbody></table>";
	echo "<div class=paging>";

	if ($offset!=0) {
		$prevoffset = $offset-10;
		echo "<span class=prevnext> <a href=index.php?module=gejala&offset=$prevoffset>Back</a></span>";
	}
	else {
		echo "<span class=disabled>Back</span>";//cetak halaman tanpa link
	}
	//hitung jumlah halaman
	$halaman = intval($baris/$limit);//Pembulatan

	if ($baris%$limit){
		$halaman++;
	}
	for($i=1;$i<=$halaman;$i++){
		$newoffset = $limit * ($i-1);
		if($offset!=$newoffset){
			echo "<a href=index.php?module=gejala&offset=$newoffset>$i</a>";
			//cetak halaman
		}
		else {
			echo "<span class=current>".$i."</span>";//cetak halaman tanpa link
		}
	}

	//cek halaman akhir
	if(!(($offset/$limit)+1==$halaman) && $halaman !=1){

		//jika bukan halaman terakhir maka berikan next
		$newoffset = $offset + $limit;
		echo "<span class=prevnext><a href=index.php?module=gejala&offset=$newoffset>Next</a>";
	}
	else {
		echo "<span class=disabled>Next</span>";//cetak halaman tanpa link
	}
	
	echo "</div>";
	}else{
	echo "<br><b>Data Kosong !</b>";
	}
	}
    break;
  
  case "tambahgejala":
    echo "<form name=text_form method=POST action='$aksi?module=gejala&act=input' onsubmit='return Blank_TextField_Validator()'>$csrfField
          <br><br><table class='table table-bordered'>
		  <tr><td width=120>Nama Gejala</td><td><input type=text autocomplete='off' placeholder='Masukkan gejala baru...' class='form-control' name='nama_gejala' size=30></td></tr>
		  <tr><td></td><td><input class='btn btn-success admin-compact-button' type=submit name=submit value='Simpan' >
		  <input class='btn td-button td-button--secondary admin-compact-button' type=button name=batal value='Batal' onclick=\"window.location.href='?module=gejala';\"></td></tr>
          </table></form>";
     break;
    
  case "editgejala":
    $edit=\Illuminate\Support\Facades\DB::select("SELECT * FROM gejala WHERE kode_gejala=?", [$id]);
    $r=(array) ($edit[0] ?? null);
    abort_unless($r, 404);
	
    echo "<form name=text_form method=POST action='$aksi?module=gejala&act=update' onsubmit='return Blank_TextField_Validator()'>$csrfField
          <input type=hidden name=id value='$r[kode_gejala]'>
          <br><br><table class='table table-bordered'>
		  <tr><td width=120>Nama Gejala</td><td><input autocomplete='off' type=text class='form-control' name='nama_gejala' size=30 value=\"$r[nama_gejala]\"></td></tr>
          <tr><td></td><td><input class='btn btn-success admin-compact-button' type=submit name=submit value='Simpan' >
		  <input class='btn td-button td-button--secondary admin-compact-button' type=button value='Batal' onclick=\"window.location.href='?module=gejala';\"></td></tr>
          </table></form>";
    break;  
}
?>
