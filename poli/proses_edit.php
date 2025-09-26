<?php
// koneksi database
include_once('../koneksi.php');

// Mengambil data dari form
    $id = $_POST['idedit'];
	$nama   = $_POST['nama'];
	

// Menuliskan query
    $qry = mysqli_query($koneksi,"UPDATE poli SET Nama_Poli='$nama' 
    WHERE 	Poli_ID='$id'");
                    

// Pengalihan Halaman
    header('Location: index.php');
?>
