<script Language="JavaScript">
<!-- 
function Blank_TextField_Validator()
{
if (text_form.username.value == "")
{
   alert("Username tidak boleh kosong !");
   text_form.username.focus();
   return (false);
}
if (text_form.password && text_form.password.value == "")
{
   alert("Password tidak boleh kosong !");
   text_form.password.focus();
   return (false);
}
return (true);
}
-->
</script>
<?php

$aksi="modul/admin/aksi_admin.php";
$deleteAction = static function (string $username) use ($aksi): string {
    if (strcasecmp($username, \App\Admin::PROTECTED_USERNAME) === 0) {
        return '';
    }

    $url = $aksi.'?'.http_build_query(['module' => 'admin', 'act' => 'hapus', 'id' => $username]);
    $handler = "confirmIt('Anda yakin akan menghapusnya ?', ".\Illuminate\Support\Js::from($url).")";

    return '<button type="button" class="btn btn-danger admin-compact-button" onclick="'.e($handler).'">'
        .'<i class="fa-solid fa-trash" aria-hidden="true"></i> Hapus</button>';
};
switch($act){
	// Tampil admin
  default:
  	//jumlah data yang ditampilkan perpage
	$limit = 10;
	if (empty ($offset)) {
		$offset = 0;
	}
  $tampil=\Illuminate\Support\Facades\DB::select("SELECT * FROM admin ORDER BY username");
	require dirname(__DIR__, 2).'/admin-toolbar.php';
		  	$baris=count($tampil);
	if ($keyword !== ''){
			$numrows = count(\Illuminate\Support\Facades\DB::select("SELECT * FROM admin where username like ?", ['%'.$keyword.'%']));
			if ($numrows > 0){
				echo "<div class='alert alert-success alert-dismissible'>
                <h4><i class='fa-solid fa-check'></i> Sukses!</h4>
                Admin yang anda cari di temukan.
              </div>";
				$i = 1;
	echo" <table class='table table-bordered' style='overflow-x=auto' cellpadding='0' cellspacing='0'>
          <thead>
            <tr>
              <th>No</th>
              <th>Username</th>
              <th>Nama Lengkap</th>
              <th scope='col' class='admin-action-cell'>Aksi</th>
            </tr>
          </thead>
		  <tbody>"; 
	$hasil = \Illuminate\Support\Facades\DB::select("SELECT * FROM admin where username like ?", ['%'.$keyword.'%']);
	$no = 1;
	$counter = 1;
    foreach ($hasil as $r) {
        $r = (array) $r;
	$hapus = $deleteAction($r['username']);
	if ($counter % 2 == 0) $warna = "light";
	else $warna = "dark";
       echo "<tr class='".$warna."'>
			 <td align=center>$no</td>
	         <td>$r[username]</td>
	         <td>$r[nama_lengkap]</td>
			 <td class='admin-action-cell'><div class='admin-row-actions'><a class='btn btn-success admin-compact-button' href=admin/editadmin/$r[username]><i class='fa-solid fa-pen-to-square' aria-hidden='true'></i> Ubah</a> $hapus</div></td></tr>";
      $no++;
	  $counter++;
    }
    echo "</tbody></table>";
			}
			else{
				echo "<div class='alert alert-danger alert-dismissible'>
                <h4><i class='fa-solid fa-ban'></i> Gagal!</h4>
                Maaf, Admin yang anda cari tidak ditemukan , silahkan inputkan dengan benar dan cari kembali.
              </div>";
			}
		}else{
	
	if($baris>0){
	echo" <table class='table table-bordered' style='overflow-x=auto' cellpadding='0' cellspacing='0'>
          <thead>
            <tr>
              <th>No</th>
              <th>Username</th>
              <th>Nama Lengkap</th>
              <th scope='col' class='admin-action-cell'>Aksi</th>
            </tr>
          </thead>
		  <tbody>
		  "; 
	$hasil = \Illuminate\Support\Facades\DB::select("SELECT * FROM admin ORDER BY username limit ?, ?", [$offset, $limit]);
	$no = 1;
	$no = 1 + $offset;
	$counter = 1;
    foreach ($hasil as $r) {
        $r = (array) $r;
	$hapus = $deleteAction($r['username']);
	if ($counter % 2 == 0) $warna = "dark";
	else $warna = "light";
       echo "<tr class='".$warna."'>
			 <td align=center>$no</td>
	         <td>$r[username]</td>
	         <td>$r[nama_lengkap]</td>
			 <td class='admin-action-cell'><div class='admin-row-actions'><a class='btn btn-success admin-compact-button' href=admin/editadmin/$r[username]><i class='fa-solid fa-pen-to-square' aria-hidden='true'></i> Ubah</a> $hapus</div></td></tr>";
      $no++;
	  $counter++;
    }
    echo "</tbody></table>";
	echo "<div class=paging>";

	if ($offset!=0) {
		$prevoffset = $offset-10;
		echo "<span class=prevnext> <a href=index.php?module=admin&offset=$prevoffset>Back</a></span>";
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
			echo "<a href=index.php?module=admin&offset=$newoffset>$i</a>";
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
		echo "<span class=prevnext><a href=index.php?module=admin&offset=$newoffset>Next</a>";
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
  
  case "tambahadmin":
	echo "<form name=text_form method=POST action='$aksi?module=admin&act=input' onsubmit='return Blank_TextField_Validator()'>$csrfField
          <br><br><table class='table table-bordered'>
		  <tr><td>Nama Lengkap</td>   <td>  <input autocomplete='off' placeholder='Masukkan nama lengkap...' type=text class='form-control' name='nama_lengkap' size=30></td></tr>
          <tr><td>Username</td>   <td>  <input autocomplete='off' placeholder='Masukkan username...' type=text class='form-control' name='username' size=30></td></tr>
		  <tr><td>Password</td>   <td> <input autocomplete='off' placeholder='Masukkan password admin...' type=password class='form-control' name='password' size=30></td></tr>
		  <tr><td></td><td>
		  <input class='btn btn-success admin-compact-button' type=submit name=submit value='Simpan' >
		  <input class='btn td-button td-button--secondary admin-compact-button' type=button name=batal value='Batal' onclick=\"window.location.href='?module=admin';\">
		  </td></tr>
          </table></form>";
     break;
    
  case "editadmin":
    $edit=\Illuminate\Support\Facades\DB::select("SELECT * FROM admin WHERE username=?", [$id]);
    $r=(array) ($edit[0] ?? null);
    abort_unless($r, 404);
	
    echo "<form name=text_form method=POST action='$aksi?module=admin&act=update' onsubmit='return Blank_TextField_Validator()'>$csrfField
          <input type=hidden name=id value='$r[username]'>
          <br><br><table class='table table-bordered'>
	      <tr><td>Username</td> <td>  <input autocomplete='off' type=text class='form-control' name='username' value=\"$r[username]\" size=30></td></tr>
	      <tr><td>Nama Lengkap</td> <td>  <input autocomplete='off' type=text class='form-control' name='nama_lengkap' value=\"$r[nama_lengkap]\" size=30></td></tr>
          <tr><td></td><td>
		  <input class='btn btn-success admin-compact-button' type=submit name=submit value='Simpan' >
		  <input class='btn td-button td-button--secondary admin-compact-button' type=button name=batal value='Batal' onclick=\"window.location.href='?module=admin';\"></td></tr>
          </table></form>";
    break;  
}
?>
