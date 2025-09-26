<?php
include('../koneksi.php');

if (isset($_GET['id'])) {
	$id = $_GET['id'];
	$qry = mysqli_query($koneksi, "DELETE FROM berobat WHERE No_Transaksi = '$id'");
}
header('Location: index.php');
?>
