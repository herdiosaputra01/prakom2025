<?php
// Proses Hapus Data
include('../koneksi.php');

$id = $_GET['id'];

$qry = mysqli_query($koneksi, "DELETE FROM pasien WHERE pasienKlinik_ID = '$id'");

header("Location: index.php");
?>