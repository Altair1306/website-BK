<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

include("connection.php");
include("filter.php");

if (isset($_POST["submit"])) {

    if ($_POST["submit"] == "Search") {
        $search = filter_html($_POST["search"]);
        if (empty($search)) {
            setcookie("record[search]", "", time() - 3600);  // Proper cookie deletion
        } else {
            setcookie("record[search]", $search);
        }
        header("Location: m_record_add.php");
        exit();
    }

    if ($_POST["submit"] == "SearchErase") {
        setcookie("record[search]", "", time() - 3600);  // Proper deletion
        header("Location: m_record_add.php");
        exit();
    }

    if ($_POST["submit"] == "Add") {
        $add_nis = filter_html($_POST["add_nis"]);
        $add_nis_err = "";

        if (isset($_COOKIE["record"]["nis"])) {
            foreach ($_COOKIE["record"]["nis"] as $key => $value) {
                if ($value == $add_nis) {
                    $add_nis_err = $add_nis;
                    header("Location: m_record_add.php?add_nis_err={$add_nis_err}");
                    exit();
                }
            }
            $key = count($_COOKIE["record"]["nis"]);  // Get the next key
            setcookie("record[nis][$key]", $add_nis);
        } else {
            setcookie("record[nis][0]", $add_nis);
        }
        header("Location: m_record_add.php");
        exit();
    }

    if ($_POST["submit"] == "Delete") {
        $key_del_nis = filter_html($_POST["key_del_nis"]);
        setcookie("record[nis][$key_del_nis]", "", time() - 3600);  // Proper deletion
        header("Location: m_record_add.php");
        exit();
    }

    if ($_POST["submit"] == "SAVE") {
        $tgl = filter_html($_POST["tgl"]);
        $bln = filter_html($_POST["bln"]);
        $thn = filter_html($_POST["thn"]);
        $layanan = filter_html($_POST["layanan"]);
        $tempat = filter_html($_POST["tempat"]);
        $uraian = filter_html($_POST["uraian"]);
        $keterangan = filter_html($_POST["keterangan"]);

        $save_record_err = "";

        if (!isset($_COOKIE["record"]["nis"])) {
            $save_record_err .= "Minimal harus ada 1 <b>data siswa</b> yang ditambahkan <br>";
        }

        if ($layanan == "0") {
            $save_record_err .= "<b>Layanan</b> harus dipilih";
        } else {
            setcookie("record[layanan]", $layanan);
        }

        if (empty($save_record_err)) {
            $tanggal = "$thn-$bln-$tgl";

            $query = "SELECT MAX(idx) FROM record";
            $result = mysqli_query($conn, $query);
            $data = mysqli_fetch_row($result);
            $idx = (int) $data[0] + 1;

            foreach ($_COOKIE["record"]["nis"] as $nis) {
                $query = "INSERT INTO record VALUES ($idx, '$tanggal', '$nis', '$layanan', '$tempat', '$uraian', '$keterangan')";
                $result = mysqli_query($conn, $query);
                if (!$result) {
                    die("Query gagal: " . mysqli_errno($conn) . " - " . mysqli_error($conn));
                }
            }

            // Clear cookies after saving
            foreach ($_COOKIE["record"]["nis"] as $key => $value) {
                setcookie("record[nis][$key]", "", time() - 3600);
            }

            setcookie("record[search]", "", time() - 3600);
            setcookie("record[layanan]", "", time() - 3600);

            $save_record_succ = urlencode("Penambahan Record Kegiatan berhasil");
            header("Location: m_record.php?pesan_out={$save_record_succ}&tipe=success");
        } else {
            header("Location: m_record_add.php?save_record_err=" . urlencode($save_record_err));
        }
        exit();
    }

    if ($_POST["submit"] == "CANCEL") {
        // Clear all relevant cookies
        foreach (["nis", "tanggal", "search", "layanan", "tempat", "uraian", "keterangan"] as $key) {
            if (isset($_COOKIE["record"][$key])) {
                foreach ($_COOKIE["record"][$key] as $k => $v) {
                    setcookie("record[$key][$k]", "", time() - 3600);
                }
            }
        }

        $pesan_out = urlencode("Penambahan Record Kegiatan dibatalkan");
        header("Location: m_record.php?pesan_out={$pesan_out}&tipe=warning");
        exit();
    }
}
?>
