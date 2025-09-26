<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Dokter - Klinik Sehat</title>

    <!-- Bootstrap & Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        body{
            background-color:#f7fcff;     /* senada halaman lain */
        }
        .card-header{
            background:linear-gradient(90deg,#0d6efd 0%,#20c997 100%);
            color:#fff;
        }
        .table thead th{
            background-color:#eaf4fb;
            color:#0d6efd;
        }
        .btn-primary,.btn-info{
            background-color:#0d6efd;
            border:none;
        }
        .btn-info:hover,.btn-primary:hover{
            background-color:#0b5ed7;
        }
        .btn-danger{
            border:none;
        }
    </style>
</head>
<body>

<?php include('../navbar.php'); ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg rounded-4">
                <div class="card-header text-center py-3">
                    <h3 class="mb-0"><i class="fa-solid fa-user-doctor me-2"></i>Data Dokter</h3>
                </div>

                <div class="card-body">
                    <a href="form.php" class="btn btn-success mb-4">
                        <i class="fa fa-plus me-1"></i>Tambah Data
                    </a>

                    <div class="table-responsive">
                        <table class="table table-striped align-middle text-center shadow-sm">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Dokter</th>
                                    <th>Nama Poli</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                include('../koneksi.php');
                                $qry = "SELECT * FROM dokter
                                        INNER JOIN poli ON dokter.Poli_ID = poli.Poli_ID
                                        ORDER BY dokter.Dokter_ID ASC";
                                $result = mysqli_query($koneksi,$qry);
                                $no = 1;
                                foreach($result as $row){
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $row['Nama_Dokter'] ?></td>
                                    <td><?= $row['Nama_Poli'] ?></td>
                                    <td>
                                        <a href="edit.php?id=<?= $row['Dokter_ID'] ?>"
                                           class="btn btn-info btn-sm me-1">
                                           <i class="fa fa-pen"></i> Edit
                                        </a>

                                        <button type="button" class="btn btn-danger btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalHapus<?= $row['Dokter_ID'] ?>">
                                            <i class="fa fa-trash"></i> Hapus
                                        </button>

                                        <!-- Modal konfirmasi -->
                                        <div class="modal fade" id="modalHapus<?= $row['Dokter_ID'] ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title text-danger">Peringatan</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        Yakin ingin menghapus Dokter <strong><?= $row['Nama_Dokter'] ?></strong>?
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <a href="hapus.php?id=<?= $row['Dokter_ID'] ?>" class="btn btn-danger">Hapus</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div><!-- card-body -->
            </div><!-- card -->
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>