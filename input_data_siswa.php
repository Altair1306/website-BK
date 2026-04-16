<?php
if (isset($_POST["submit"])) {
    $nis = htmlentities(strip_tags(trim($_POST["nis"])));
    $nama = htmlentities(strip_tags(trim($_POST["nama"])));
    $tingkat = htmlentities(strip_tags(trim($_POST["tingkat"])));
    $kelas = htmlentities(strip_tags(trim($_POST["kelas"])));
    $jurusan = htmlentities(strip_tags(trim($_POST["jurusan"])));
    $password = htmlentities(strip_tags(trim($_POST["password"])));

    $error = "";

    include("connection.php");

    // Escape karakter untuk keamanan
    $nis = mysqli_real_escape_string($conn, $nis);
    $nama = mysqli_real_escape_string($conn, $nama);
    $tingkat = mysqli_real_escape_string($conn, $tingkat);
    $kelas = mysqli_real_escape_string($conn, $kelas);
    $jurusan = mysqli_real_escape_string($conn, $jurusan);
    $password = mysqli_real_escape_string($conn, $password);

    // Cek apakah NIS sudah ada
    $query = "SELECT * FROM siswa WHERE nis = '$nis'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $error .= "NIS sudah terdaftar.";
    } else {
        // Simpan data siswa ke dalam tabel
        $query = "INSERT INTO siswa (nis, nama, tingkat, kelas, jurusan, password) VALUES ('$nis', '$nama', '$tingkat', '$kelas', '$jurusan', '$password')";
        $result = mysqli_query($conn, $query);

        if ($result) {
            $success = "Data siswa berhasil disimpan.";
        } else {
            $error .= "Gagal menyimpan data siswa. Silakan coba lagi.";
        }
    }

    mysqli_free_result($result);
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Home Admin</title>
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
        <h1>Input Data Siswa</h1>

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
                    <li><a href="admin_dashboard.php">Home</a></li>
                        <!-- <li><a href="m_record.php">Record</a></li>
                        <li><a href="jadwal_konseling.php">Jadwal</a></li>
                        <li><a href="logout.php" class="btn btn-danger">Logout</a></li> -->
                    </ul>
                </div>
            </div>
        </nav>
        <!-- End Navbar -->

        <form action="input_siswa.php" method="post">
            <div class="form-group">
                <label for="nis">NIS</label>
                <input type="text" name="nis" id="nis" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" name="nama" id="nama" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="tingkat">Tingkat</label>
                <input type="text" name="tingkat" id="tingkat" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="kelas">Kelas</label>
                <input type="text" name="kelas" id="kelas" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="jurusan">Jurusan</label>
                <input type="text" name="jurusan" id="jurusan" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>

            <button type="submit" name="submit" class="btn btn-primary">Simpan Data</button>
        </form>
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
