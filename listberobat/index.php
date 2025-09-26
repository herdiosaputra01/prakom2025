<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Berobat - Klinik Mekar Sehat</title>

    <!-- Bootstrap & Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        body{
            background-color:#f7fcff;
        }
        .card-header{
            background:linear-gradient(90deg,#0d6efd 0%,#20c997 100%);
            color:#fff;
        }
        .table thead th{
            background-color:#eaf4fb;
            color:#0d6efd;
        }
        .btn-success{
            background-color:#20c997;
            border:none;
        }
        .btn-success:hover{
            background-color:#1aaa7f;
        }
        @media print {
            .btn, nav { display:none !important; }
            body { background-color:#fff; }
            .card { box-shadow:none; }
        }
    </style>
</head>
<body>

<?php
    include_once('../navbar.php');
    include_once('../koneksi.php');
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-11">
            <div class="card shadow-lg rounded-4">
                <div class="card-header text-center py-3">
                    <h3 class="mb-0"><i class="fa-solid fa-file-lines me-2"></i>Laporan Data Berobat</h3>
                </div>
                <div class="card-body">
                    <button onclick="window.print()" class="btn btn-success mb-4">
                        <i class="fa fa-print me-1"></i> Print
                    </button>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle text-center shadow-sm">
                            <thead>
                                <tr>
                                    <th>No Transaksi</th>
                                    <th>Tanggal Berobat</th>
                                    <th>Nama Pasien</th>
                                    <th>Usia</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Keluhan</th>
                                    <th>Nama Poli</th>
                                    <th>Dokter</th>
                                    <th>Biaya Administrasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $qry = "SELECT *
                                        FROM berobat
                                        INNER JOIN pasien ON berobat.pasienKlinik_ID = pasien.pasienKlinik_ID
                                        INNER JOIN dokter ON berobat.Dokter_ID = dokter.Dokter_ID
                                        INNER JOIN poli ON dokter.Poli_ID = poli.Poli_ID
                                        ORDER BY berobat.No_Transaksi ASC";
                                $result = mysqli_query($koneksi, $qry);

                                foreach ($result as $row) {
                                    $tgl_berobat = $row['Tanggal_Berobat']
                                        ? date('d/m/Y', strtotime($row['Tanggal_Berobat']))
                                        : '-';

                                    // Hitung usia
                                    $usia = '-';
                                    if (!empty($row['Tanggal_LahirPasien'])) {
                                        $lahir = new DateTime($row['Tanggal_LahirPasien']);
                                        $today = new DateTime();
                                        $usia = $today->diff($lahir)->y . ' tahun';
                                    }
                                ?>
                                <tr>
                                    <td><?= $row['No_Transaksi'] ?></td>
                                    <td><?= $tgl_berobat ?></td>
                                    <td><?= $row['Nama_pasienKlinik'] ?></td>
                                    <td><?= $usia ?></td>
                                    <td><?= $row['Jenis_KelaminPasien'] ?></td>
                                    <td><?= $row['Keluhan_Pasien'] ?></td>
                                    <td><?= $row['Nama_Poli'] ?></td>
                                    <td><?= $row['Nama_Dokter'] ?></td>
                                    <td>Rp <?= number_format($row['Biaya_Adm'],0,',','.') ?></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div><!-- table-responsive -->

                </div><!-- card-body -->
            </div><!-- card -->
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
