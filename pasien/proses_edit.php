<?php
// koneksi database
include_once('../koneksi.php');

// Mengambil data dari form
    $id = $_POST['idedit'];
	$nama   = $_POST['nama'];
	$tgl_lahir = $_POST['tgl'];
	$jk     = $_POST['jk'];
	$alamat = $_POST['alamat'];

// Menuliskan query
    $qry = mysqli_query($koneksi,"UPDATE pasien SET Nama_pasienKlinik='$nama', 
    Tanggal_LahirPasien='$tgl_lahir',Jenis_KelaminPasien='$jk', Alamat_Pasien='$alamat' 
    WHERE pasienKlinik_ID='$id'");
                    

// Pengalihan Halaman
    header('Location: index.php');
?>
