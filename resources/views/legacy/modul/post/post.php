<title>Post - Chirexs 1.0</title>
<script type="text/javascript">
    function Blank_TextField_Validator()
    {
      if (text_form.nama_post.value == "")
      {
        alert("Nama Post tidak boleh kosong !");
        text_form.nama_post.focus();
        return (false);
      }
      return (true);
    }
    function Blank_TextField_Validator_Cari()
    {
      if (text_form.keyword.value == "")
      {
        alert("Isi dulu keyword pencarian !");
        text_form.keyword.focus();
        return (false);
      }
      return (true);
    }
</script>
<?php

$aksi = "modul/post/aksi_post.php";
switch ($act) {
    // Tampil post
    default:
                //jumlah data yang ditampilkan perpage
        $limit = 15;
        if (empty($offset)) {
            $offset = 0;
        }
        $tampil = \Illuminate\Support\Facades\DB::select("SELECT * FROM post ORDER BY kode_post");
        echo "<form method=POST action='?module=post' name=text_form onsubmit='return Blank_TextField_Validator_Cari()'>$csrfField
          <br><br><table class='table table-bordered'>
		  <tr><td><input class='btn bg-olive margin' type=button name=tambah value='Tambah Post' onclick=\"window.location.href='post/tambahpost';\"><input type=text name='keyword' style='margin-left: 10px;' placeholder='Ketik dan tekan cari...' class='form-control' value='".e($keyword)."' /> <input class='btn bg-olive margin' type=submit value='   Cari   ' name=Go></td> </tr>
          </table></form>";
        $baris = count($tampil);
        if ($keyword !== '') {
            $numrows = count(\Illuminate\Support\Facades\DB::select("SELECT * FROM post where nama_post like ?", ['%'.$keyword.'%']));
            if ($numrows > 0) {
                echo "<div class='alert alert-success alert-dismissible'>
                <h4><i class='icon fa fa-check'></i> Sukses!</h4>
                Post yang anda cari di temukan.
              </div>";
                $i = 1;
                echo" <table class='table table-bordered' style='overflow-x=auto' cellpadding='0' cellspacing='0'>
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Post</th>
			  <th>Detail Post</th>
			  <th>Saran Post</th>
              <th>Aksi</th>
            </tr>
          </thead>
		  <tbody>";
                $hasil = \Illuminate\Support\Facades\DB::select("SELECT * FROM post where nama_post like ?", ['%'.$keyword.'%']);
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
			 <td>$r[nama_post]</td>
			 <td>$r[det_post]</td>
			 <td>$r[srn_post]</td>
			 <td align=center><a type='button' class='btn btn-success margin' href=post/editpost/$r[kode_post]><i class='fa fa-pencil-square-o' aria-hidden='true'></i> Ubahx </a> &nbsp;
	          <a type='button' class='btn btn-danger margin' href=\"JavaScript: confirmIt('Anda yakin akan menghapusnya ?','$aksi?module=post&act=hapus&id=$r[kode_post]','','','','u','n','Self','Self')\" onMouseOver=\"self.status=''; return true\" onMouseOut=\"self.status=''; return true\"> <i class='fa fa-trash-o' aria-hidden='true'></i> Hapus</a>
             </td></tr>";
                    $no++;
                    $counter++;
                }
                echo "</tbody></table>";
            }
            else {
                echo "<div class='alert alert-danger alert-dismissible'>
                <h4><i class='icon fa fa-ban'></i> Gagal!</h4>
                Maaf, Post yang anda cari tidak ditemukan , silahkan inputkan dengan benar dan cari kembali.
              </div>";
            }
        } else {

            if ($baris > 0) {
                echo" <table class='table table-bordered' style='overflow-x=auto' cellpadding='0' cellspacing='0'>
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Post</th>
			  <th>Detail Post</th>
			  <th>Saran Post</th>
              <th>Aksi</th>
            </tr>
          </thead>
		  <tbody>
		  ";
                $hasil = \Illuminate\Support\Facades\DB::select("SELECT * FROM post ORDER BY kode_post limit ?, ?", [$offset, $limit]);
                $no = 1;
                $no = 1 + $offset;
                $counter = 1;
                foreach ($hasil as $r) {
                    $r = (array) $r;
                    $warna = $counter % 2 === 0 ? 'dark' : 'light';
                    $r['det_post'] = \Illuminate\Support\Str::limit(strip_tags($r['det_post']), 140);
                    $r['srn_post'] = \Illuminate\Support\Str::limit(strip_tags($r['srn_post']), 140);
                    echo "<tr class='" . $warna . "'>
			 <td align=center>$no</td>
			 <td>$r[nama_post]</td>
			 <td>$r[det_post]</td>
			 <td>$r[srn_post]</td>
			 <td align=center>
			 <a type='button' class='btn btn-success margin' href=post/editpost/$r[kode_post]><i class='fa fa-pencil-square-o' aria-hidden='true'></i> Ubah </a> &nbsp;
	          <a type='button' class='btn btn-danger margin' href=\"JavaScript: confirmIt('Anda yakin akan menghapusnya ?','$aksi?module=post&act=hapus&id=$r[kode_post]','','','','u','n','Self','Self')\" onMouseOver=\"self.status=''; return true\" onMouseOut=\"self.status=''; return true\">
			  <i class='fa fa-trash-o' aria-hidden='true'></i> Hapus</a>
             </td></tr>";
                    $no++;
                    $counter++;
                }
                echo "</tbody></table>";
                echo "<div class=paging>";

                if ($offset != 0) {
                    $prevoffset = $offset - 10;
                    echo "<span class=prevnext> <a href=index.php?module=post&offset=$prevoffset>Back</a></span>";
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
                        echo "<a href=index.php?module=post&offset=$newoffset>$i</a>";
                        //cetak halaman
                    } else {
                        echo "<span class=current>" . $i . "</span>"; //cetak halaman tanpa link
                    }
                }

                //cek halaman akhir
                if (!(($offset / $limit) + 1 == $halaman) && $halaman != 1) {

                    //jika bukan halaman terakhir maka berikan next
                    $newoffset = $offset + $limit;
                    echo "<span class=prevnext><a href=index.php?module=post&offset=$newoffset>Next</a>";
                } else {
                    echo "<span class=disabled>Next</span>"; //cetak halaman tanpa link
                }

                echo "</div>";
            } else {
                echo "<br><b>Data Kosong !</b>";
            }
        }
        break;

    case "tambahpost":
        echo "<form name=text_form method=POST action='$aksi?module=post&act=input' onsubmit='return Blank_TextField_Validator()' enctype='multipart/form-data'>$csrfField
          <br><br><table class='table table-bordered'>
		  <tr><td width=120>Nama Post</td><td><input autocomplete='off' type=text placeholder='Masukkan post baru...' class='form-control' name='nama_post' size=30></td></tr>
		  <tr><td width=120>Detail Post</td><td> <textarea id='editor1' rows='4' cols='50' class='form-control' name='det_post'type=text placeholder='Masukkan detail post baru...'></textarea></td></tr>
		  <tr><td width=120>Saran Post</td><td><textarea id='editor2' rows='4' cols='50' class='form-control' name='srn_post'type=text placeholder='Masukkan saran post baru...'></textarea></td></tr>
		  <tr><td width=120>Gambar Post</td><td>Upload Gambar (Ukuran Maks = 1 MB) : <input type='file' class='form-control' name='gambar' required /></td></tr>
		  <tr><td></td><td><input class='btn btn-success' type=submit name=submit value='Simpan' >
		  <input class='btn btn-danger' type=button name=batal value='Batal' onclick=\"window.location.href='?module=post';\"></td></tr>
          </table></form>";
        break;

    case "editpost":
        $edit = \Illuminate\Support\Facades\DB::select("SELECT * FROM post WHERE kode_post=?", [$id]);
        $r = (array) ($edit[0] ?? null);
    abort_unless($r, 404);
        if ($r['gambar']) {
            $gambar = 'gambar/' . $r['gambar'];
        } else {
            $gambar = 'gambar/noimage.png';
        }

        echo "<form name=text_form method=POST action='$aksi?module=post&act=update' onsubmit='return Blank_TextField_Validator()' enctype='multipart/form-data'>$csrfField
          <input type=hidden name=id value='$r[kode_post]'>
          <br><br><table class='table table-bordered'>
		  <tr><td width=120>Nama Post</td><td><input autocomplete='off' type=text class='form-control' name='nama_post' size=30 value=\"$r[nama_post]\"></td></tr>
		  <tr><td width=120>Detail Post</td><td><textarea id='editor1' rows='4' cols='50' type=text class='form-control' name='det_post'>$r[det_post]</textarea></td></tr>
		  <tr><td width=120>Saran Post</td><td><textarea id='editor2' rows='4' cols='50' type=text class='form-control' name='srn_post'>$r[srn_post]</textarea></td></tr>
          <tr><td width=120>Gambar Post</td><td>Upload Gambar (Ukuran Maks = 1 MB) : <input id='upload' type='file' class='form-control' name='gambar' required /></td></tr>
          <tr><td></td><td><img id='preview' src='$gambar' width=200></td></tr>
          <tr><td></td><td><input class='btn btn-success' type=submit name=submit value='Simpan' >
		  <input class='btn btn-danger' type=button name=batal value='Batal' onclick=\"window.location.href='?module=post';\"></td></tr>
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

    $(function () {
      ['editor1', 'editor2', 'editor1a', 'editor2a'].forEach(function (id) {
        if (document.getElementById(id)) {
          CKEDITOR.replace(id);
        }
      });
    })


</script>
