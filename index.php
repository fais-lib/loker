<?php
session_start();
if (!isset($_SESSION['petugas_id'])) {
    header("Location: login.php");
    exit;
}
require_once 'koneksi.php';

// Ambil daftar loker yang sedang dipinjam
$aktif_query = mysqli_query($conn_loker, "SELECT * FROM sirkulasi_loker WHERE status = 'dipinjam' ORDER BY waktu_pinjam DESC");
$sedang_dipinjam = [];
$loker_terpakai = [];
while ($row = mysqli_fetch_assoc($aktif_query)) {
    $sedang_dipinjam[] = $row;
    $loker_terpakai[$row['nomor_loker']] = $row['nama_pemustaka'];
}

// Ambil 10 riwayat terakhir
$riwayat_query = mysqli_query($conn_loker, "SELECT * FROM sirkulasi_loker ORDER BY id DESC LIMIT 10");

$total_loker = 20;
$jumlah_terpakai = count($loker_terpakai);
$jumlah_tersedia = $total_loker - $jumlah_terpakai;
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LokerLib — Sirkulasi Loker Perpustakaan</title>
    <link rel="icon" href="assets/images/image_3f60e13c.png">
    <link href="https://googleapis.com" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <style>
        /* ==========================================
           CUSTOMIZE BOOTSTRAP 5.3 — LIBRARY THEME
           ========================================== */
        :root {
            --bs-font-sans-serif: 'Plus Jakarta Sans', sans-serif;
            --bs-primary: #0d9488;
            --bs-primary-rgb: 13, 148, 136;
            --bs-body-bg: #f4f7f6;
            --bs-body-color: #1e293b;
            --bs-border-color: #e2e8f0;
            --bs-border-radius: 0.85rem;
        }

        body {
            font-family: var(--bs-font-sans-serif);
            background-image: radial-gradient(at 0% 0%, rgba(13, 148, 136, 0.08) 0px, transparent 50%);
        }

        .navbar-custom {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--bs-border-color);
        }

        .btn-primary {
            --bs-btn-bg: #0d9488;
            --bs-btn-border-color: #0d9488;
            --bs-btn-hover-bg: #0f766e;
            --bs-btn-hover-border-color: #0f766e;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(13, 148, 136, 0.25);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(13, 148, 136, 0.35);
        }

        .card-modern {
            background: #ffffff;
            border: 1px solid var(--bs-border-color);
            border-radius: 1.15rem;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        }

        /* Visual Grid Loker Interaktif */
        .locker-box {
            border-radius: 0.85rem;
            padding: 0.75rem 0.5rem;
            text-align: center;
            font-weight: 700;
            border: 1.5px solid transparent;
            transition: all 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
            cursor: pointer;
            user-select: none;
        }

        .locker-free {
            background: #f0fdf4;
            border-color: #bbf7d0;
            color: #15803d;
        }

        .locker-free:hover {
            transform: translateY(-3px) scale(1.04);
            background: #0d9488;
            border-color: #0d9488;
            color: #ffffff;
            box-shadow: 0 8px 16px rgba(13, 148, 136, 0.25);
        }

        .locker-busy {
            background: #fff1f2;
            border-color: #fecdd3;
            color: #be123c;
            cursor: not-allowed;
            opacity: 0.85;
        }

        /* Soft Badges */
        .badge-soft-success {
            background: rgba(16, 185, 129, 0.14);
            color: #059669;
        }

        .badge-soft-warning {
            background: rgba(245, 158, 11, 0.14);
            color: #d97706;
        }

        .badge-soft-secondary {
            background: rgba(100, 116, 139, 0.14);
            color: #475569;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #0d9488;
            box-shadow: 0 0 0 4px rgba(13, 148, 136, 0.14);
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-custom sticky-top py-3">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="index.php">
                <span class="bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                    <i class="bi bi-safe2-fill"></i>
                </span>
                <span>Loker<span class="text-primary">Lib</span></span>
            </a>

            <!-- Indikator Status Koneksi INLISLite -->
            <div class="d-flex align-items-center gap-3">
                <!-- Status INLISLite -->
                <?php if ($conn_inlis): ?>
                    <span class="badge badge-soft-success rounded-pill px-3 py-2 d-none d-md-inline-block">
                        <i class="bi bi-database-check me-1"></i> INLISLite Aktif
                    </span>
                <?php endif; ?>

                <!-- Info Petugas Piket -->
                <div class="d-flex align-items-center gap-2 border-start ps-3">
                    <div class="text-end d-none d-sm-block">
                        <div class="fw-bold small lh-1"><?= htmlspecialchars($_SESSION['nama_petugas']) ?></div>
                        <small class="text-muted" style="font-size: 0.72rem;"><?= htmlspecialchars($_SESSION['jabatan']) ?></small>
                    </div>
                    <a href="logout.php" class="btn btn-sm btn-outline-danger rounded-3 px-2 py-1" title="Keluar" onclick="return confirm('Keluar dari sesi petugas?')">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <!-- Notifikasi -->
        <?php if (isset($_GET['pesan'])): ?>
            <?php if ($_GET['pesan'] === 'sukses_pinjam'): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3">
                    <i class="bi bi-check-circle-fill me-2"></i>Kunci loker berhasil diserahkan kepada pemustaka!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif ($_GET['pesan'] === 'sukses_kembali'): ?>
                <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm rounded-3">
                    <i class="bi bi-arrow-return-left me-2"></i>Kunci loker telah dikembalikan dan slot kembali tersedia.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif ($_GET['pesan'] === 'loker_penuh'): ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Nomor loker tersebut sedang digunakan! Pilih loker yang hijau.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Statistik Ringkas -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card-modern p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold">Total Kapasitas Loker</div>
                        <div class="fs-3 fw-bold mt-1"><?= $total_loker ?> <span class="fs-6 fw-normal text-muted">Slot</span></div>
                    </div>
                    <div class="bg-light rounded-3 p-3 text-secondary fs-4"><i class="bi bi-grid-3x3-gap-fill"></i></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-modern p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold">Loker Tersedia</div>
                        <div class="fs-3 fw-bold text-success mt-1"><?= $jumlah_tersedia ?> <span class="fs-6 fw-normal text-muted">Slot</span></div>
                    </div>
                    <div class="badge-soft-success rounded-3 p-3 fs-4"><i class="bi bi-unlock-fill"></i></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-modern p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold">Sedang Dipinjam</div>
                        <div class="fs-3 fw-bold text-danger mt-1"><?= $jumlah_terpakai ?> <span class="fs-6 fw-normal text-muted">Slot</span></div>
                    </div>
                    <div class="bg-danger-subtle text-danger rounded-3 p-3 fs-4"><i class="bi bi-lock-fill"></i></div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Kolom Kiri: Form Peminjaman + Peta Loker -->
            <div class="col-lg-5">
                <div class="card-modern p-4 mb-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-key-fill text-primary me-2"></i>Pinjam Kunci Loker</h5>
                    <form action="proses.php" method="POST">
                        <input type="hidden" name="aksi" value="pinjam">

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nomor Anggota / NIM / NIK</label>
                            <div class="input-group">
                                <input type="text" name="no_anggota" id="inputNoAnggota" class="form-control" placeholder="Ketik lalu tekan Enter / Tab..." required>
                                <button type="button" id="btnCekAnggota" class="btn btn-outline-secondary">
                                    <i class="bi bi-search"></i> Cek
                                </button>
                            </div>
                            <div id="statusInlis" class="form-text small mt-1"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Pemustaka</label>
                            <input type="text" name="nama_pemustaka" id="inputNama" class="form-control" placeholder="Otomatis terisi jika ada di INLISLite" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Nomor Loker (Klik kotak di bawah atau pilih)</label>
                            <select name="nomor_loker" id="selectLoker" class="form-select" required>
                                <option value="">-- Pilih Nomor Loker Tersedia --</option>
                                <?php for ($i = 1; $i <= $total_loker; $i++):
                                    $kode = 'L-' . str_pad($i, 2, '0', STR_PAD_LEFT);
                                    if (!isset($loker_terpakai[$kode])): ?>
                                        <option value="<?= $kode ?>"><?= $kode ?> (Tersedia)</option>
                                <?php endif;
                                endfor; ?>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2">
                            <i class="bi bi-check2-circle me-1"></i> Serahkan Kunci Loker
                        </button>
                    </form>
                </div>

                <!-- Peta Status 20 Loker -->
                <div class="card-modern p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0">Denah Status Loker</h6>
                        <small class="text-muted">Klik loker hijau untuk memilih</small>
                    </div>
                    <div class="row g-2">
                        <?php for ($i = 1; $i <= $total_loker; $i++):
                            $kode = 'L-' . str_pad($i, 2, '0', STR_PAD_LEFT);
                            $terisi = isset($loker_terpakai[$kode]);
                        ?>
                            <div class="col-3">
                                <div class="locker-box <?= $terisi ? 'locker-busy' : 'locker-free' ?>"
                                    data-kode="<?= $kode ?>"
                                    title="<?= $terisi ? 'Dipakai: ' . htmlspecialchars($loker_terpakai[$kode]) : 'Tersedia - Klik untuk pilih' ?>">
                                    <div class="small"><?= $kode ?></div>
                                    <i class="bi <?= $terisi ? 'bi-lock-fill' : 'bi-unlock' ?> small"></i>
                                </div>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Daftar Peminjam Aktif & Riwayat -->
            <div class="col-lg-7">
                <div class="card-modern p-4 mb-4">
                    <h5 class="fw-bold mb-3">Loker Sedang Dipinjam (<?= $jumlah_terpakai ?>)</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="small text-uppercase text-muted">
                                <tr>
                                    <th>Loker</th>
                                    <th>Pemustaka</th>
                                    <th>Jam Pinjam</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($sedang_dipinjam) > 0): ?>
                                    <?php foreach ($sedang_dipinjam as $item): ?>
                                        <tr>
                                            <td><span class="badge bg-danger-subtle text-danger fs-6 px-3 py-2"><?= htmlspecialchars($item['nomor_loker']) ?></span></td>
                                            <td>
                                                <div class="fw-bold"><?= htmlspecialchars($item['nama_pemustaka']) ?></div>
                                                <small class="text-muted">ID: <?= htmlspecialchars($item['no_anggota']) ?></small>
                                            </td>
                                            <td class="small text-muted">
                                                <?= date('H:i', strtotime($item['waktu_pinjam'])) ?> WIB
                                            </td>
                                            <td class="text-end">
                                                <a href="proses.php?kembali=<?= $item['id'] ?>"
                                                    class="btn btn-sm btn-outline-success fw-semibold rounded-3"
                                                    onclick="return confirm('Konfirmasi pengembalian kunci loker <?= $item['nomor_loker'] ?>?')">
                                                    <i class="bi bi-arrow-return-left me-1"></i> Kembalikan
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4 small">
                                            Semua loker saat ini kosong dan siap digunakan.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Riwayat Sirkulasi Terakhir -->
                <div class="card-modern p-4">
                    <h6 class="fw-bold mb-3 text-muted">10 Aktivitas Terakhir</h6>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0 small">
                            <thead>
                                <tr class="text-muted">
                                    <th>Loker</th>
                                    <th>Nama</th>
                                    <th>Pinjam</th>
                                    <th>Kembali</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($log = mysqli_fetch_assoc($riwayat_query)): ?>
                                    <tr>
                                        <td class="fw-bold"><?= htmlspecialchars($log['nomor_loker']) ?></td>
                                        <td><?= htmlspecialchars($log['nama_pemustaka']) ?></td>
                                        <td><?= date('d/m H:i', strtotime($log['waktu_pinjam'])) ?></td>
                                        <td><?= $log['waktu_kembali'] ? date('d/m H:i', strtotime($log['waktu_kembali'])) : '-' ?></td>
                                        <td>
                                            <?php if ($log['status'] === 'dipinjam'): ?>
                                                <span class="badge badge-soft-warning">Dipinjam</span>
                                            <?php else: ?>
                                                <span class="badge badge-soft-success">Selesai</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    <script>
        // 1. Klik Denah Loker Hijau -> Otomatis Pilih di Dropdown
        document.querySelectorAll('.locker-free').forEach(box => {
            box.addEventListener('click', () => {
                document.getElementById('selectLoker').value = box.dataset.kode;
            });
        });

        // 2. Cek Nomor Anggota ke Database INLISLite via AJAX
        async function cekAnggotaInlis() {
            const noAnggota = document.getElementById('inputNoAnggota').value.trim();
            const statusEl = document.getElementById('statusInlis');
            const namaInput = document.getElementById('inputNama');

            if (!noAnggota) return;

            statusEl.innerHTML = '<span class="text-muted">Mencari di database INLISLite...</span>';

            try {
                const res = await fetch(`proses.php?cek_anggota=${encodeURIComponent(noAnggota)}`);
                const data = await res.json();

                if (data.found) {
                    namaInput.value = data.nama;
                    statusEl.innerHTML = `<span class="text-success fw-semibold"><i class="bi bi-check-circle-fill"></i> Anggota ditemukan di INLISLite (Aktif s.d. ${data.aktif})</span>`;
                } else {
                    statusEl.innerHTML = '<span class="text-warning"><i class="bi bi-info-circle"></i> Tidak ditemukan di INLISLite, silakan ketik nama manual.</span>';
                    namaInput.focus();
                }
            } catch (err) {
                statusEl.innerHTML = '';
            }
        }

        document.getElementById('btnCekAnggota').addEventListener('click', cekAnggotaInlis);
        document.getElementById('inputNoAnggota').addEventListener('blur', cekAnggotaInlis);
    </script>
</body>

</html>