<?php
// Proses Hapus Data
include('../koneksi.php');

$id = $_GET['id'];

$qry = mysqli_query($koneksi, "DELETE FROM poli WHERE Poli_ID = '$id'");

header("Location: index.php");
?>