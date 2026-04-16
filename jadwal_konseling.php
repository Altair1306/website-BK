<?php
require_once 'connection.php';

// Fungsi untuk mencari siswa
function cariSiswa($nama) {
    global $conn;
    $sql = "SELECT nis, nama FROM siswa WHERE nama LIKE ?";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }
    $namaCari = "%" . $nama . "%";
    $stmt->bind_param("s", $namaCari);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}


// Fungsi untuk mengecek apakah jadwal dengan NIS tertentu sudah ada
function cekJadwalExist($nis) {
    global $conn;
    $sql = "SELECT 1 FROM jadwal_konseling WHERE nis = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }
    $stmt->bind_param("s", $nis);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->num_rows > 0;
}

/// Fungsi untuk menyimpan jadwal konseling
function simpanJadwalKonseling($nis, $tanggal, $waktu, $deskripsi) {
    global $conn;

    // Cek apakah jadwal dengan NIS ini sudah ada
    if (cekJadwalExist($nis)) {
        return "Jadwal dengan NIS ini sudah ada!";
    }

    $sql = "INSERT INTO jadwal_konseling (nis, tanggal, waktu, deskripsi) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }
    $stmt->bind_param("ssss", $nis, $tanggal, $waktu, $deskripsi);

    if ($stmt->execute()) {
        // Kirim notifikasi ke siswa
        $pesan = "Jadwal konseling Anda telah berhasil disimpan pada tanggal " . $tanggal . " pukul " . $waktu;
        $notif_sql = "INSERT INTO notifikasi_siswa (nis, pesan, tanggal) VALUES (?, ?, ?)";
        $notif_stmt = $conn->prepare($notif_sql);
        if ($notif_stmt) {
            $notif_stmt->bind_param("sss", $nis, $pesan, $tanggal);
            $notif_stmt->execute();
            $notif_stmt->close();
        }
        return true;
    } else {
        return "Gagal menyimpan jadwal: " . $stmt->error;
    }
}


// Fungsi untuk mengupdate jadwal konseling
function updateJadwalKonseling($id, $nis, $tanggal, $waktu, $deskripsi) {
    global $conn;

    $sql = "UPDATE jadwal_konseling SET nis = ?, tanggal = ?, waktu = ?, deskripsi = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }
    $stmt->bind_param("ssssi", $nis, $tanggal, $waktu, $deskripsi, $id);

    if ($stmt->execute()) {
        return true;
    } else {
        return "Gagal mengupdate jadwal: " . $stmt->error;
    }
}

// Fungsi untuk menghapus jadwal konseling
function hapusJadwalKonseling($id) {
    global $conn;

    $sql = "DELETE FROM jadwal_konseling WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        return true;
    } else {
        return "Gagal menghapus jadwal: " . $stmt->error;
    }
}

// Fungsi untuk menampilkan semua jadwal konseling
function tampilkanJadwalKonseling() {
    global $conn;
    $sql = "SELECT jk.id, jk.nis, s.nama, jk.tanggal, jk.waktu, jk.deskripsi 
            FROM jadwal_konseling jk 
            JOIN siswa s ON jk.nis = s.nis
            ORDER BY jk.tanggal, jk.waktu";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Proses form jika ada POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['cari'])) {
        $hasilPencarian = cariSiswa($_POST['nama']);
    } elseif (isset($_POST['simpan'])) {
        $berhasil = simpanJadwalKonseling($_POST['nis'], $_POST['tanggal'], $_POST['waktu'], $_POST['deskripsi']);
    } elseif (isset($_POST['update'])) {
        $berhasilUpdate = updateJadwalKonseling($_POST['id'], $_POST['nis'], $_POST['tanggal'], $_POST['waktu'], $_POST['deskripsi']);
    } elseif (isset($_POST['hapus'])) {
        $berhasilHapus = hapusJadwalKonseling($_POST['id']);
    }
}

// Ambil semua jadwal konseling untuk ditampilkan
$jadwalKonseling = tampilkanJadwalKonseling();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Konseling</title>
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
    <div class="container mt-5">
        <h1 class="text-center">JADWAL KONSELING</h1>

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

        <div class="card mb-4">
            <div class="card-header">Cari Siswa</div>
            <div class="card-body">
                <form method="post">
                    <div class="form-group">
                        <input type="text" class="form-control" name="nama" placeholder="Nama Siswa">
                    </div>
                    <button type="submit" name="cari" class="btn btn-primary">Cari</button>
                </form>

                <?php if (isset($hasilPencarian)): ?>
                    <h3>Hasil Pencarian:</h3>
                    <ul class="list-group">
                    <?php foreach ($hasilPencarian as $siswa): ?>
                        <li class="list-group-item"><?php echo htmlspecialchars($siswa['nis'] . ' - ' . $siswa['nama']); ?></li>
                    <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">Buat Jadwal Konseling</div>
            <div class="card-body">
                <form method="post">
                    <div class="form-group">
                        <input type="text" class="form-control" name="nis" placeholder="NIS Siswa" required>
                    </div>
                    <div class="form-group">
                        <input type="date" class="form-control" name="tanggal" required>
                    </div>
                    <div class="form-group">
                        <input type="time" class="form-control" name="waktu" required>
                    </div>
                    <div class="form-group">
                        <textarea class="form-control" name="deskripsi" placeholder="Deskripsi Konseling" required></textarea>
                    </div>
                    <button type="submit" name="simpan" class="btn btn-success">Simpan Jadwal</button>
                </form>

                <?php if (isset($berhasil)): ?>
                    <?php if ($berhasil === true): ?>
                        <p class="alert alert-success">Jadwal konseling berhasil disimpan!</p>
                    <?php elseif (is_string($berhasil)): ?>
                        <p class="alert alert-danger">Error: <?php echo htmlspecialchars($berhasil); ?></p>
                    <?php else: ?>
                        <p class="alert alert-danger">Gagal menyimpan jadwal konseling.</p>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">List Jadwal Konseling</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($jadwalKonseling as $jadwal): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($jadwal['nis']); ?></td>
                            <td><?php echo htmlspecialchars($jadwal['nama']); ?></td>
                            <td><?php echo htmlspecialchars($jadwal['tanggal']); ?></td>
                            <td><?php echo htmlspecialchars($jadwal['waktu']); ?></td>
                            <td><?php echo htmlspecialchars($jadwal['deskripsi']); ?></td>
                            <td>
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($jadwal['id']); ?>">
                                    <button type="submit" name="hapus" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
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
