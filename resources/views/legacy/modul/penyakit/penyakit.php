<script type="text/javascript">
    function Blank_TextField_Validator()
    {
      if (text_form.nama_penyakit.value == "")
      {
        alert("Nama Penyakit tidak boleh kosong !");
        text_form.nama_penyakit.focus();
        return (false);
      }
      return (true);
    }

  </script>
  <?php

  
  $aksi = "modul/penyakit/aksi_penyakit.php";
  switch ($act) {
    // Tampil penyakit
    default:
            //jumlah data yang ditampilkan perpage
      $limit = 15;
      if (empty($offset)) {
        $offset = 0;
      }
      $tampil = \Illuminate\Support\Facades\DB::select("SELECT * FROM penyakit ORDER BY kode_penyakit");
      require dirname(__DIR__, 2).'/admin-toolbar.php';
      $baris = count($tampil);
      if ($keyword !== '') {
        $numrows = count(\Illuminate\Support\Facades\DB::select("SELECT * FROM penyakit where nama_penyakit like ?", ['%'.$keyword.'%']));
        if ($numrows > 0) {
          echo "<div class='alert alert-success alert-dismissible'>
                <h4><i class='fa-solid fa-check'></i> Sukses!</h4>
                Penyakit yang anda cari di temukan.
              </div>";
          $i = 1;
          echo" <table class='table table-bordered' style='overflow-x=auto' cellpadding='0' cellspacing='0'>
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Penyakit</th>
			  <th>Detail Penyakit</th>
			  <th>Saran Penyakit</th>
              <th scope='col' class='admin-action-cell'>Aksi</th>
            </tr>
          </thead>
		  <tbody>";
          $hasil = \Illuminate\Support\Facades\DB::select("SELECT * FROM penyakit where nama_penyakit like ?", ['%'.$keyword.'%']);
          $no = 1;
          $counter = 1;
          foreach ($hasil as $r) {
              $r = (array) $r;
            if ($counter % 2 == 0)
              $warna = "dark";
            else
              $warna = "light";
            echo "<tr class='" . $warna . "'>
			 <td align=center>$no</td>
			 <td>$r[nama_penyakit]</td>
			 <td>$r[det_penyakit]</td>
			 <td>$r[srn_penyakit]</td>
			 <td class='admin-action-cell'><div class='admin-row-actions'><a class='btn btn-success admin-compact-button' href=penyakit/editpenyakit/$r[kode_penyakit]><i class='fa-solid fa-pen-to-square' aria-hidden='true'></i> Ubah</a>
	          <a type='button' class='btn btn-danger admin-compact-button' href=\"JavaScript: confirmIt('Anda yakin akan menghapusnya ?','$aksi?module=penyakit&act=hapus&id=$r[kode_penyakit]','','','','u','n','Self','Self')\" onMouseOver=\"self.status=''; return true\" onMouseOut=\"self.status=''; return true\"> <i class='fa-solid fa-trash' aria-hidden='true'></i> Hapus</a></div></td></tr>";
            $no++;
            $counter++;
          }
          echo "</tbody></table>";
        }
        else {
          echo "<div class='alert alert-danger alert-dismissible'>
                <h4><i class='fa-solid fa-ban'></i> Gagal!</h4>
                Maaf, Penyakit yang anda cari tidak ditemukan , silahkan inputkan dengan benar dan cari kembali.
              </div>";
        }
      } else {

        if ($baris > 0) {
          echo" <table class='table table-bordered' style='overflow-x=auto' cellpadding='0' cellspacing='0'>
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Penyakit</th>
			  <th>Detail Penyakit</th>
			  <th>Saran Penyakit</th>
              <th scope='col' class='admin-action-cell'>Aksi</th>
            </tr>
          </thead>
		  <tbody>
		  ";
          $hasil = \Illuminate\Support\Facades\DB::select("SELECT * FROM penyakit ORDER BY kode_penyakit limit ?, ?", [$offset, $limit]);
          $no = 1;
          $no = 1 + $offset;
          $counter = 1;
          foreach ($hasil as $r) {
              $r = (array) $r;
            if ($counter % 2 == 0)
              $warna = "dark";
            else
              $warna = "light";
            echo "<tr class='" . $warna . "'>
			 <td align=center>$no</td>
			 <td>$r[nama_penyakit]</td>
			 <td>$r[det_penyakit]</td>
			 <td>$r[srn_penyakit]</td>
			 <td class='admin-action-cell'><div class='admin-row-actions'><a class='btn btn-success admin-compact-button' href=penyakit/editpenyakit/$r[kode_penyakit]><i class='fa-solid fa-pen-to-square' aria-hidden='true'></i> Ubah</a>
	          <a type='button' class='btn btn-danger admin-compact-button' href=\"JavaScript: confirmIt('Anda yakin akan menghapusnya ?','$aksi?module=penyakit&act=hapus&id=$r[kode_penyakit]','','','','u','n','Self','Self')\" onMouseOver=\"self.status=''; return true\" onMouseOut=\"self.status=''; return true\">
			  <i class='fa-solid fa-trash' aria-hidden='true'></i> Hapus</a></div></td></tr>";
            $no++;
            $counter++;
          }
          echo "</tbody></table>";
          echo "<div class=paging>";

          if ($offset != 0) {
            $prevoffset = $offset - 10;
            echo "<span class=prevnext> <a href=index.php?module=penyakit&offset=$prevoffset>Back</a></span>";
          } else {
            echo "<span class=disabled>Back</span>"; //cetak halaman tanpa link
          }
          //hitung jumlah halaman
          $halaman = intval($baris / $limit); //Pembulatan

          if ($baris % $limit) {
            $halaman++;
          }
          for ($i = 1; $i <= $halaman; $i++) {
            $newoffset = $limit * ($i - 1);
            if ($offset != $newoffset) {
              echo "<a href=index.php?module=penyakit&offset=$newoffset>$i</a>";
              //cetak halaman
            } else {
              echo "<span class=current>" . $i . "</span>"; //cetak halaman tanpa link
            }
          }

          //cek halaman akhir
          if (!(($offset / $limit) + 1 == $halaman) && $halaman != 1) {

            //jika bukan halaman terakhir maka berikan next
            $newoffset = $offset + $limit;
            echo "<span class=prevnext><a href=index.php?module=penyakit&offset=$newoffset>Next</a>";
          } else {
            echo "<span class=disabled>Next</span>"; //cetak halaman tanpa link
          }

          echo "</div>";
        } else {
          echo "<br><b>Data Kosong !</b>";
        }
      }
      break;

    case "tambahpenyakit":
      echo "<form name=text_form method=POST action='$aksi?module=penyakit&act=input' onsubmit='return Blank_TextField_Validator()' enctype='multipart/form-data'>$csrfField
          <br><br><table class='table table-bordered'>
		  <tr><td width=120>Nama Penyakit</td><td><input autocomplete='off' type=text placeholder='Masukkan penyakit baru...' class='form-control' name='nama_penyakit' size=30></td></tr>
		  <tr><td width=120>Detail Penyakit</td><td> <textarea rows='4' cols='50' class='form-control' name='det_penyakit'type=text placeholder='Masukkan detail penyakit baru...'></textarea></td></tr>
		  <tr><td width=120>Saran Penyakit</td><td><textarea rows='4' cols='50' class='form-control' name='srn_penyakit'type=text placeholder='Masukkan saran penyakit baru...'></textarea></td></tr>
          <tr><td width=120>Gambar Post</td><td>Upload Gambar (Ukuran Maks = 1 MB) : <input type='file' class='form-control' name='gambar' required /></td></tr>		  
          <tr><td></td><td><input class='btn btn-success admin-compact-button' type=submit name=submit value='Simpan' >
		  <input class='btn td-button td-button--secondary admin-compact-button' type=button name=batal value='Batal' onclick=\"window.location.href='?module=penyakit';\"></td></tr>
          </table></form>";
      break;

    case "editpenyakit":
      $edit = \Illuminate\Support\Facades\DB::select("SELECT * FROM penyakit WHERE kode_penyakit=?", [$id]);
      $r = (array) ($edit[0] ?? null);
    abort_unless($r, 404);
      if ($r['gambar']) {
        $gambar = 'gambar/penyakit/' . $r['gambar'];
      } else {
        $gambar = 'gambar/noimage.png';
      }

      echo "<form name=text_form method=POST action='$aksi?module=penyakit&act=update' onsubmit='return Blank_TextField_Validator()' enctype='multipart/form-data'>$csrfField
          <input type=hidden name=id value='$r[kode_penyakit]'>
          <br><br><table class='table table-bordered'>
		  <tr><td width=120>Nama Penyakit</td><td><input autocomplete='off' type=text class='form-control' name='nama_penyakit' size=30 value=\"$r[nama_penyakit]\"></td></tr>
		  <tr><td width=120>Detail Penyakit</td><td><textarea rows='4' cols='50' type=text class='form-control' name='det_penyakit'>$r[det_penyakit]</textarea></td></tr>
		  <tr><td width=120>Saran Penyakit</td><td><textarea rows='4' cols='50' type=text class='form-control' name='srn_penyakit'>$r[srn_penyakit]</textarea></td></tr>
          <tr><td width=120>Gambar Post</td><td>Upload Gambar (Ukuran Maks = 1 MB) : <input id='upload' type='file' class='form-control' name='gambar' required /></td></tr>
          <tr><td></td><td><img id='preview' src='$gambar' width=200></td></tr>          
          <tr><td></td><td><input class='btn btn-success admin-compact-button' type=submit name=submit value='Simpan' >
		  <input class='btn td-button td-button--secondary admin-compact-button' type=button name=batal value='Batal' onclick=\"window.location.href='?module=penyakit';\"></td></tr>
          </table></form>";
      break;
  }
  ?>


  <script>
    function readURL(input) {

      if (input.files &&
              input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
          $('#preview').attr('src', e.target.result);
        }

        reader.readAsDataURL(input.files[0]);
      }
    }

    $("#upload").change(function () {
      readURL(this);
    });

    


  </script>
