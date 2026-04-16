<?php
session_start();
// Cek apakah user sudah login
// if (!isset($_SESSION["nis"])) {
//   header("Location: login.php");
//   exit;
// }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home | Pengelolaan Arsip Bimbingan Konseling</title>

    <!-- Bootstrap -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <link rel="icon" href="img/logo1.png">
</head>

<body class="mybody">
    <!-- Background -->
    <img class="mybg" src="img/bg.jpg" alt="" style="z-index: -1;">
    <!-- End Background -->

    <!-- Navbar -->
    <nav class="navbar navbar-inverse navbar-fixed-top">
        <div class="container-fluid">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#target-list">
                    <span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span>
                </button>
            </div>
            <div class="collapse navbar-collapse" id="target-list">
                <form class="navbar-form navbar-right">
                    <div class="form-group myform-group">
                        <a href="login.php" class="btn btn-primary">Login</a>
                    </div>
                </form>
                <ul class="nav navbar-nav navbar-right mynavbar-nav">
                    <li class="active"><a href="index.php">Home</a></li>
                    <li><a href="m_about.php">About</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- End Navbar -->

    <!-- Content -->
    <div class="container">
        <div class="jumbotron myjumbotron">
            <h1>Welcome</h1>
            <p>Selamat datang di Aplikasi Pengelolaan Arsip Bimbingan Konseling</p>

            <!-- Articles Section -->
            <div class="articles-section">
                <h2>Artikel Terkait</h2>
                <ul class="list-group">
                    <?php
                    // Array of articles with images
                    $articles = [
                        [
                            "title" => "Pentingnya Konseling untuk Remaja",
                            "link" => "https://www.halodoc.com/artikel/tujuan-bimbingan-konseling-untuk-perkembangan-psikologi-remaja#:~:text=Tujuan%20Bimbingan%20Konseling%20pada%20Remaja&text=Membantu%20merencanakan%20karier%20di%20masa,diri%20di%20lingkungan%20atau%20sekolah.",
                            "image" => "img/konseling_remaja.jpg"
                        ],
                        [
                            "title" => "Strategi Menghadapi Stres",
                            "link" => "https://www.alodokter.com/ternyata-tidak-sulit-mengatasi-stres",
                            "image" => "img/mengatasi_stress.png"
                        ],
                        [
                            "title" => "Kesehatan Mental di Lingkungan Sekolah",
                            "link" => "https://osc.medcom.id/community/mendukung-kesehatan-mental-di-sekolah-menciptakan-lingkungan-yang-positif-6610",
                            "image" => "img/kesehatan_mental.png"
                        ],
                        [
                            "title" => "Tips untuk Siswa dalam Mengelola Emosi",
                            "link" => "https://edukasi.kompas.com/read/2023/04/09/100900371/5-cara-mengatasi-emosi-yang-tidak-stabil-siswa-perlu-coba",
                            "image" => "img/mengelola_emosi.png"
                        ]
                    ];

                    foreach ($articles as $article) {
                        echo '<li class="list-group-item">';
                        echo '<div class="media">';
                        echo '<div class="media-left">';
                        echo '<img class="media-object" src="' . htmlspecialchars($article['image']) . '" alt="' . htmlspecialchars($article['title']) . '" style="width: 64px; height: 64px;">';
                        echo '</div>';
                        echo '<div class="media-body">';
                        echo '<h4 class="media-heading"><a href="' . htmlspecialchars($article['link']) . '">' . htmlspecialchars($article['title']) . '</a></h4>';
                        echo '</div>';
                        echo '</div>';
                        echo '</li>';
                    }
                    ?>
                </ul>
            </div>
            <!-- End Articles Section -->
        </div>
    </div>
    <!-- End Content -->

    <!-- Footer -->
    <footer>
        <div class="container text-center">
            <div class="row">
                <div class="col-sm-12">
                    <p><span class="glyphicon glyphicon-copyright-mark"></span> Copyright <?php echo date("Y"); ?> Ibnu</p>
                </div>
            </div>
        </div>
    </footer>
    <!-- End Footer -->

    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="js/jquery-3.2.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>
</html>
