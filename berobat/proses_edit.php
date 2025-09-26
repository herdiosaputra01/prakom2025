<?php
// koneksi database
include_once('../koneksi.php');

// Mengambil data dari form
$trans = $_POST["trans"];
$pasien = $_POST["pasien"];
$tgl = $_POST["tgl"];
$bln = $_POST["bln"];
$thn = $_POST["thn"];
$tanggal = $thn."-".$bln."-".$tgl;
$dokter = $_POST["dokter"];
$keluhan = $_POST["keluhan"];
$biaya = $_POST["biaya"];

// Menuliskan query
    $qry = mysqli_query($koneksi,"UPDATE berobat SET PasienKlinik_ID='$pasien', 
    Tanggal_Berobat='$tgl',Dokter_ID='$dokter', Keluhan_Pasien='$keluhan',Biaya_Adm='$biaya'
    WHERE No_Transaksi='$trans'");
                    

// Pengalihan Halaman
    header('Location: index.php');
?>
