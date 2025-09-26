<?php
include('../koneksi.php');

$id  = $_GET['id'];
$qry = mysqli_query($koneksi, "SELECT * FROM berobat WHERE No_Transaksi = '$id'");
$row = mysqli_fetch_array($qry);

$trans      = $row["No_Transaksi"];
$pasien     = $row["PasienKlinik_ID"];
$tgl_berobat= $row["Tanggal_Berobat"];
$dokter     = $row["Dokter_ID"];
$keluhan    = $row["Keluhan_Pasien"];
$biaya      = $row["Biaya_Adm"];

// pecah tanggal ke tgl, bln, thn
$tgl = $bln = $thn = '';
if (!empty($tgl_berobat)) {
    $tglArr = explode('-', $tgl_berobat);
    if (count($tglArr) === 3) {
        $thn = $tglArr[0];
        $bln = (int)$tglArr[1];
        $tgl = (int)$tglArr[2];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Data Berobat - Klinik Mekar Sehat</title>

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
        .btn-primary{
            background-color:#0d6efd;
            border:none;
        }
        .btn-primary:hover{
            background-color:#0b5ed7;
        }
        .btn-danger{
            border:none;
        }
</style>
</head>
<body>

<?php include_once('../navbar.php'); ?>

<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card rounded-4">
        <div class="card-header text-center py-3">
          <h3 class="mb-0"><i class="fa-solid fa-stethoscope me-2"></i>Edit Data Berobat</h3>
        </div>
        <div class="card-body p-4">
          <form method="post" action="proses_edit.php">

            <!-- No Transaksi -->
            <div class="form-floating mb-3">
              <input type="text" class="form-control" id="trans" name="trans"
                     value="<?= $trans ?>" readonly>
              <label for="trans">No Transaksi</label>
            </div>

            <!-- Nama Pasien -->
            <div class="form-floating mb-3">
              <select class="form-select" id="pasien" name="pasien" required>
                <option value="">Pilih Pasien</option>
                <?php
                $qPas = mysqli_query($koneksi,"SELECT * FROM pasien");
                while($p = mysqli_fetch_assoc($qPas)){
                    $sel = ($pasien==$p['pasienKlinik_ID']) ? 'selected' : '';
                    echo "<option value='{$p['pasienKlinik_ID']}' $sel>{$p['Nama_pasienKlinik']}</option>";
                }
                ?>
              </select>
              <label for="pasien">Nama Pasien</label>
            </div>

            <!-- Tanggal Berobat -->
            <div class="mb-3">
              <label class="form-label">Tanggal Berobat</label>
              <div class="row g-2">
                <div class="col-4">
                  <select class="form-select" name="tgl">
                    <option value="">Tanggal</option>
                    <?php for($i=1;$i<=31;$i++){
                        $sel = ($tgl==$i)?'selected':'';
                        echo "<option value='$i' $sel>$i</option>";
                    } ?>
                  </select>
                </div>
                <div class="col-4">
                  <select class="form-select" name="bln">
                    <option value="">Bulan</option>
                    <?php
                    $bulan = [1=>'Januari','Februari','Maret','April','Mei','Juni',
                              'Juli','Agustus','September','Oktober','November','Desember'];
                    foreach($bulan as $k=>$v){
                        $sel = ($bln==$k)?'selected':'';
                        echo "<option value='$k' $sel>$v</option>";
                    }
                    ?>
                  </select>
                </div>
                <div class="col-4">
                  <input type="number" class="form-control" name="thn" placeholder="Tahun" value="<?= $thn ?>">
                </div>
              </div>
            </div>

            <!-- Nama Dokter -->
            <div class="form-floating mb-3">
              <select class="form-select" id="dokter" name="dokter" required>
                <option value="">Pilih Dokter</option>
                <?php
                $qDok = mysqli_query($koneksi,"SELECT * FROM dokter");
                while($d = mysqli_fetch_assoc($qDok)){
                    $sel = ($dokter==$d['Dokter_ID']) ? 'selected':'';
                    echo "<option value='{$d['Dokter_ID']}' $sel>{$d['Nama_Dokter']}</option>";
                }
                ?>
              </select>
              <label for="dokter">Nama Dokter</label>
            </div>

            <!-- Keluhan -->
            <div class="form-floating mb-3">
              <input type="text" class="form-control" id="keluhan" name="keluhan"
                     value="<?= $keluhan ?>" placeholder="Keluhan pasien">
              <label for="keluhan">Keluhan Pasien</label>
            </div>

            <!-- Biaya -->
            <div class="form-floating mb-3">
              <input type="number" class="form-control" id="biaya" name="biaya"
                     value="<?= $biaya ?>" placeholder="Biaya Administrasi">
              <label for="biaya">Biaya Administrasi</label>
            </div>

            <div class="text-end">
              <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-save me-1"></i> Simpan Perubahan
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
