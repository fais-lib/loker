<?php
// 1. Koneksi Utama Aplikasi Loker
$conn_loker = mysqli_connect("localhost", "root", "", "db_loker");
if (!$conn_loker) {
    die("Koneksi db_loker gagal: " . mysqli_connect_error());
}

// 2. Koneksi ke Database INLISLite v3.3 Anda (Mode Baca)
mysqli_report(MYSQLI_REPORT_OFF);
$conn_inlis = @mysqli_connect("localhost", "root", "", "inlislite_v33");
?>
