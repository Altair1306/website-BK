<?php
session_start();

$error = "";
$username = "";
$password = "";
$role = "";
$nis = ""; // Inisialisasi variabel nis

if (isset($_POST["submit"])) {
    $username = htmlentities(strip_tags(trim($_POST["username"])));
    $password = htmlentities(strip_tags(trim($_POST["password"])));
    $role = htmlentities(strip_tags(trim($_POST["role"])));
    
    // Periksa keberadaan kunci 'nis' sebelum mengaksesnya
    $nis = isset($_POST["nis"]) ? htmlentities(strip_tags(trim($_POST["nis"]))) : "";

    if (empty($role) || (empty($username) && empty($nis)) || empty($password)) {
        $error = "Semua field harus diisi";
    } else {
        include("connection.php");

        // Validasi untuk Admin
        if ($role === 'admin' && !empty($username)) {
            $username = mysqli_real_escape_string($conn, $username);
            $password = mysqli_real_escape_string($conn, $password);
            
            $query = "SELECT * FROM user WHERE username = ? AND password = ? AND role = 'admin'";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "ss", $username, $password);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
        
            if ($row = mysqli_fetch_assoc($result)) {
                $_SESSION["user"] = $row['username'];
                $_SESSION["role"] = $row['role'];
                header("Location: ceklogin.php");
                exit;
            } else {
                $error = "Username atau Password tidak sesuai untuk Admin";
            }
        
            mysqli_stmt_close($stmt); // Tutup stmt hanya jika telah didefinisikan
        }

        // Validasi untuk Siswa
        if ($role === 'siswa' && !empty($nis)) {
    $nis = mysqli_real_escape_string($conn, $nis);
    $password = mysqli_real_escape_string($conn, $password);
    
    $query = "SELECT * FROM siswa WHERE nis = ? AND password = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ss", $nis, $password);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        $_SESSION["user"] = $row['nama']; // Asumsi nama siswa ada di kolom 'nama'
        $_SESSION["role"] = 'siswa';
        $_SESSION["nis"] = $row['nis'];
        header("Location: ceklogin.php");
        exit;
    } else {
        $error = "NIS atau Password tidak sesuai untuk Siswa";
    }

    mysqli_stmt_close($stmt); // Tutup stmt hanya jika telah didefinisikan
}

mysqli_close($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Pengelolaan Arsip Bimbingan Konseling</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link rel="icon" href="img/logo1.png">
</head>

<body class="mylogbody">
    <img class="mybg" src="img/bg.jpg" alt="">
    <div class="container">
        <div class="row">
            <div class="col-sm-6 col-sm-offset-3 col-md-4 col-md-offset-4">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <img src="img/logo1.png" alt="" class="img-responsive">
                    </div>
                    <div class="panel-body mylogpanbody">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <form action="login.php" method="post">
                            <div class="form-group">
                                <label for="username">Username:</label>
                                <input type ="text" class="form-control" name="username" id="username" value="<?php echo htmlspecialchars($username); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="password">Password:</label>
                                <input type="password" class="form-control" name="password" id="password" required>
                            </div>
                            <div class="form-group">
                                <label for="role">Pilih Role:</label>
                                <select name="role" class="form-control" required>
                                    <option value="">-- Pilih Role --</option>
                                    <option value="admin" <?php echo ($role === 'admin') ? 'selected' : ''; ?>>Admin</option>
                                    <option value="siswa" <?php echo ($role === 'siswa') ? 'selected' : ''; ?>>Siswa</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="nis">NIS:</label>
                                <input type="text" class="form-control" name="nis" id="nis" value="<?php echo htmlspecialchars($nis); ?>" <?php echo ($role === 'siswa') ? 'required' : ''; ?>>
                            </div>
                            <button type="submit" name="submit" class="btn btn-primary btn-block">Login</button>
                        </form>
                        <p class="text-center mt-3">Belum punya akun? <a href="register.php">Daftar Sekarang</a></p>
                    </div>
                    <div class="panel-footer panel-primary text-center mylogpanfoot">
                        <span class="glyphicon glyphicon-copyright-mark"></span>
                        Copyright ibnu
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="js/jquery-3.2.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>
</html>
