<?php
session_start();
if (!isset($_SESSION["user"]) || $_SESSION["role"] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Tambahkan koneksi ke database
include 'connection.php'; // pastikan file ini berisi koneksi ke database

if (isset($_SESSION['success'])) {
    echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
    unset($_SESSION['success']); // Hapus session setelah ditampilkan
}

// Buat koneksi ke database
$koneksi = new mysqli($dbhost, $dbuser, $dbpass, $dbname);
if ($koneksi->connect_error) {
    die("Connection failed: " . $koneksi->connect_error);
}

// Ambil notifikasi pengajuan konseling
$sql = "SELECT * FROM notifikasi ORDER BY created_at DESC";
$result = $koneksi->query($sql);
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
        <h1>Selamat datang di Home Admin, <?php echo htmlspecialchars($_SESSION['user']); ?></h1>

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
                    <li><a href="input_data_siswa.php">Input Data</a></li>
                        <li><a href="m_record.php">Record</a></li>
                        <li><a href="jadwal_konseling.php">Jadwal</a></li>
                        <li><a href="logout.php" class="btn btn-danger">Logout</a></li>
                    </ul>
                </div>
            </div>
        </nav>
        <!-- End Navbar -->

        <h2>Notifikasi Pengajuan Konseling</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama Siswa</th>
                    <th>NIS</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>Layanan</th>
                    <th>Keterangan</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['siswa_nama']); ?></td>
                            <td><?php echo htmlspecialchars($row['nis']); ?></td>
                            <td><?php echo htmlspecialchars($row['kelas']); ?></td>
                            <td><?php echo htmlspecialchars($row['jurusan']); ?></td>
                            <td><?php echo htmlspecialchars($row['layanan']); ?></td>
                            <td><?php echo htmlspecialchars($row['keterangan']); ?></td>
                            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">Tidak ada notifikasi.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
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

<?php
// Tutup koneksi
$koneksi->close();
?>