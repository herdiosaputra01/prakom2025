<?php
// koneksi database
include_once('../koneksi.php');

// Mengambil data dari form
	$nama   = $_POST['nama'];
	
// Menuliskan query
    $qry = mysqli_query ( $koneksi, "INSERT INTO poli (Nama_Poli) 
                    VALUES ('$nama')");

// Pengalihan Halaman
    header('Location: index.php');
?>
