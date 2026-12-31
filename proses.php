<?php
session_start();
if (!isset($_SESSION['petugas_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'koneksi.php';

// ... (biarkan sisa kode proses.php di bawah ini tetap sama seperti sebelumnya)

// A. Endpoint AJAX: Cek Nomor Anggota ke Tabel 'members' INLISLite
if (isset($_GET['cek_anggota'])) {
    header('Content-Type: application/json');
    $no = trim($_GET['cek_anggota']);

    if ($conn_inlis && $no !== '') {
        $stmt = mysqli_prepare($conn_inlis, "SELECT MemberNo, Fullname, EndDate FROM members WHERE MemberNo = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $no);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($row = mysqli_fetch_assoc($res)) {
            echo json_encode([
                'found' => true,
                'nama'  => $row['Fullname'],
                'aktif' => $row['EndDate']
            ]);
            exit;
        }
    }
    echo json_encode(['found' => false]);
    exit;
}

// B. Proses Pinjam Loker Baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'pinjam') {
    $nomor_loker    = trim($_POST['nomor_loker']);
    $no_anggota     = trim($_POST['no_anggota']);
    $nama_pemustaka = trim($_POST['nama_pemustaka']);

    // Cek apakah loker sedang dipakai
    $cek = mysqli_prepare($conn_loker, "SELECT id FROM sirkulasi_loker WHERE nomor_loker = ? AND status = 'dipinjam'");
    mysqli_stmt_bind_param($cek, "s", $nomor_loker);
    mysqli_stmt_execute($cek);
    mysqli_stmt_store_result($cek);

    if (mysqli_stmt_num_rows($cek) > 0) {
        header("Location: index.php?pesan=loker_penuh");
        exit;
    }

    $stmt = mysqli_prepare($conn_loker, "INSERT INTO sirkulasi_loker (nomor_loker, no_anggota, nama_pemustaka) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $nomor_loker, $no_anggota, $nama_pemustaka);
    mysqli_stmt_execute($stmt);

    header("Location: index.php?pesan=sukses_pinjam");
    exit;
}

// C. Proses Pengembalian Kunci Loker
if (isset($_GET['kembali'])) {
    $id = (int) $_GET['kembali'];
    $stmt = mysqli_prepare($conn_loker, "UPDATE sirkulasi_loker SET status = 'kembali', waktu_kembali = NOW() WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: index.php?pesan=sukses_kembali");
    exit;
}
?>
