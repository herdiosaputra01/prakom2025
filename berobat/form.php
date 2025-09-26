<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Berobat - Klinik Mekar Sehat</title>

    <!-- Bootstrap & Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        body{
            background-color:#f7fcff; /* lembut konsisten */
        }
        .card-header{
            background:linear-gradient(90deg,#0d6efd 0%,#20c997 100%);
            color:#fff;
        }
        .btn-primary{
            background-color:#0d6efd;
            border:none;
        }
        .btn-primary:hover{
            background-color:#0b5ed7;
        }
    </style>
</head>

<body>

<?php include('../navbar.php'); ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg rounded-4">
                <div class="card-header text-center py-3">
                    <h3 class="mb-0"><i class="fa-solid fa-notes-medical me-2"></i>Form Tambah Data Berobat</h3>
                </div>
                <div class="card-body">
                    <form method="post" action="proses_form.php">
                        <!-- No Transaksi -->
                        <div class="mb-3">
                            <label class="form-label">No Transaksi</label>
                            <input name="trans" type="text" class="form-control" placeholder="Masukkan No Transaksi" required>
                        </div>

                        <!-- Nama Pasien -->
                        <div class="mb-3">
                            <label class="form-label">Nama Pasien</label>
                            <select name="pasien" class="form-select" required>
                                <option value="">Pilih Pasien</option>
                                <?php
                                    include('../koneksi.php');
                                    $qry = mysqli_query($koneksi,"SELECT * FROM pasien");
                                    foreach ($qry as $row) {
                                        echo "<option value='{$row['pasienKlinik_ID']}'>{$row['Nama_pasienKlinik']}</option>";
                                    }
                                ?>
                            </select>
                        </div>

                        <!-- Tanggal Berobat -->
                        <div class="mb-3">
                            <label class="form-label">Tanggal Berobat</label>
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <select class="form-select" name="tgl" required>
                                        <option value="">Tanggal</option>
                                        <?php for($i=1;$i<=31;$i++) echo "<option value='$i'>$i</option>"; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select" name="bln" required>
                                        <option value="">Bulan</option>
                                        <?php
                                        $bulan=[1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',
                                                7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
                                        foreach($bulan as $k=>$v) echo "<option value='$k'>$v</option>";
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <input type="number" name="thn" class="form-control" placeholder="Tahun" required>
                                </div>
                            </div>
                        </div>

                        <!-- Nama Dokter -->
                        <div class="mb-3">
                            <label class="form-label">Nama Dokter</label>
                            <select name="dokter" class="form-select" required>
                                <option value="">Pilih Dokter</option>
                                <?php
                                    $qry = mysqli_query($koneksi,"SELECT * FROM dokter");
                                    foreach ($qry as $row) {
                                        echo "<option value='{$row['Dokter_ID']}'>{$row['Nama_Dokter']}</option>";
                                    }
                                ?>
                            </select>
                        </div>

                        <!-- Keluhan -->
                        <div class="mb-3">
                            <label class="form-label">Keluhan Pasien</label>
                            <input name="keluhan" type="text" class="form-control" placeholder="Tuliskan Keluhan" required>
                        </div>

                        <!-- Biaya Administrasi -->
                        <div class="mb-3">
                            <label class="form-label">Biaya Administrasi</label>
                            <input name="biaya" type="number" class="form-control" placeholder="Masukkan Biaya" required>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-plus me-1"></i> Tambah
                            </button>
                            <a href="index.php" class="btn btn-secondary ms-2">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
