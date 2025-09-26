<?php
// koneksi database
include_once('../koneksi.php');

// Mengambil data dari form
	$nama   = $_POST['nama'];
	$tgl_lahir = $_POST['tgl'];
	$jk     = $_POST['jk'];
	$alamat = $_POST['alamat'];

// Menuliskan query
    $qry = mysqli_query ( $koneksi, "INSERT INTO pasien (Nama_pasienKlinik, Tanggal_LahirPasien, Jenis_KelaminPasien, Alamat_Pasien) 
                    VALUES ('$nama', '$tgl_lahir', '$jk', '$alamat')");

// Pengalihan Halaman
    header('Location: index.php');
?>
