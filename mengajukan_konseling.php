<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== 'siswa') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Mengajukan Konseling</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link rel="icon" href="img/logo1.png">
</head>

<body>
    <!-- background -->
    <img class="mybg" src="img/bg.jpg" alt="" style="z-index: -1;">
    <!-- end background -->
    
    <div class="container">
        <h1>Mengajukan Konseling</h1>
<!-- Navbar -->

<nav class="navbar navbar-inverse navbar-fixed-top">
            <div class="container-fluid">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#target-list">
                        <span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span>
                    </button>
                </div>
                <div class="collapse navbar-collapse" id="target-list">
                    <ul class="nav navbar-nav navbar-right mynavbar-nav">
                    <li><a href="siswa_dashboard.php">Home</a></li>
                        <!-- <li><a href="m_record.php">Record</a></li>
                        <li><a href="jadwal_konseling.php">Jadwal</a></li>
                        <li><a href="logout.php" class="btn btn-danger">Logout</a></li> -->
                    </ul>
                </div>
            </div>
        </nav>
        <!-- End Navbar -->

        <form action="proses_konseling.php" method="post">
            <div class="form-group">
                <label for="nama">Nama:</label>
                <input type="text" class="form-control" id="nama" name="nama" required>
            </div>
            <div class="form-group">
                <label for="nis">NIS:</label>
                <input type="text" class="form-control" id="nis" name="nis" required>
            </div>
            <div class="form-group">
                <label for="kelas">Kelas:</label>
                <input type="text" class="form-control" id="kelas" name="kelas" required>
            </div>
            <div class="form-group">
                <label for="jurusan">Jurusan:</label>
                <input type="text" class="form-control" id="jurusan" name="jurusan" required>
            </div>
            <div class="form-group">
                <label for="layanan" class="col-sm-2 control-label">Layanan</label>
                <div class="col-sm-10">
                    <select name="layanan" class="form-control" required>
                        <option value="0">Pilih layanan</option>
                        <optgroup label="LAYANAN DASAR">
                            <option value="A01">Bimbingan Klasikal</option>
                            <option value="A02">Layanan Orientasi</option>
                            <option value="A03">Layanan Informasi</option>
                            <option value="A04">Bimbingan Kelompok</option>
                            <option value="A05">Layanan Pengumpulan Data</option>
                        </optgroup>
                        <optgroup label="LAYANAN RESPONSIF">
                            <option value="B01">Konseling Individual</option>
                            <option value="B02">Konseling Kelompok</option>
                            <option value="B03">Konsultasi Guru</option>
                            <option value="B04">Konsultasi Orang Tua</option>
                            <option value="B05">Konsultasi Siswa</option>
                            <option value="B06">Kolaborasi Guru</option>
                            <option value="B07">Kolaborasi Orang Tua</option>
                            <option value="B08">Kolaborasi Siswa</option>
                            <option value="B09">Konferensi Kasus</option>
                            <option value="B10">Home Visit</option>
                        </optgroup>
                        <optgroup label="LAYANAN PERENCANAAN INDIVIDUAL">
                            <option value="C01">Penilaian Individual/Kelompok</option>
                            <option value="C02">Layanan Konsultasi Hasil Penilaian Individual/Kelompok</option>
                        </optgroup>
                        <optgroup label="DUKUNGAN SISTEM">
                            <option value="D01">Pengembangan Profesional</option>
                            <option value="D02">Manajemen Program</option>
                            <option value="D03">Layanan Kerjasama</option>
                        </optgroup>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label for="keterangan">Keterangan:</label>
                <textarea class="form-control" id="keterangan" name="keterangan" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Ajukan Konseling</button>
        </ form>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container text-center">
            <div class="row">
                <div class="col-sm-12">
                    <p><span class="glyphicon glyphicon-copyright-mark"></span>
                    Copyright <?php echo date("Y"); ?> Ibnu </p>
                </div>
            </div>
        </div>
    </footer>
    <!-- End Footer -->

    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="js/jquery-3.2.1.min.js"></script>
    <!-- Include all compiled plugins (below), or include individual files as needed -->
    <script src="js/bootstrap.min.js"></script>
</body>
</html>