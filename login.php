<?php
session_start();
require_once 'koneksi.php';

// Jika sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['petugas_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
$old_username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $old_username = $username; // Simpan username yang diketik agar tidak hilang jika gagal

    $stmt = mysqli_prepare($conn_loker, "SELECT id, username, password, nama_petugas, jabatan FROM petugas WHERE username = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($res)) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['petugas_id']   = $user['id'];
            $_SESSION['nama_petugas'] = $user['nama_petugas'];
            $_SESSION['jabatan']      = $user['jabatan'];
            header("Location: index.php");
            exit;
        }
    }
    $error = 'Username atau kata sandi salah!';
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Petugas — LokerLib</title>
    <link rel="icon" href="assets/images/image_3f60e13c.png">    
    <link href="https://googleapis.com" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <style>
        :root {
            --bs-font-sans-serif: 'Plus Jakarta Sans', sans-serif;
            --bs-primary: #0d9488;
        }

        body {
            font-family: var(--bs-font-sans-serif);
            background-color: #f4f7f6;
            background-image:
                radial-gradient(at 0% 0%, rgba(13, 148, 136, 0.14) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(15, 118, 110, 0.12) 0px, transparent 50%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            border: 1px solid #e2e8f0;
            border-radius: 1.35rem;
            box-shadow: 0 20px 35px -10px rgba(15, 23, 42, 0.08);
            width: 100%;
            max-width: 410px;
        }

        .btn-primary {
            --bs-btn-bg: #0d9488;
            --bs-btn-border-color: #0d9488;
            --bs-btn-hover-bg: #0f766e;
            --bs-btn-hover-border-color: #0f766e;
            font-weight: 600;
            border-radius: 0.8rem;
            box-shadow: 0 6px 16px rgba(13, 148, 136, 0.25);
        }

        .form-control {
            border-radius: 0.8rem;
            padding: 0.7rem 0.95rem;
        }

        .form-control:focus {
            border-color: #0d9488;
            box-shadow: none;
        }

        .input-group:focus-within {
            border-radius: 0.8rem;
            box-shadow: 0 0 0 4px rgba(13, 148, 136, 0.14);
        }

        .input-group:focus-within .input-group-text,
        .input-group:focus-within .form-control,
        .input-group:focus-within .btn-eye {
            border-color: #0d9488;
        }

        .btn-eye {
            border: 1px solid #dee2e6;
            border-left: 0;
            background-color: #ffffff;
            color: #64748b;
            border-top-right-radius: 0.8rem !important;
            border-bottom-right-radius: 0.8rem !important;
            padding: 0 0.9rem;
            transition: color 0.2s ease;
        }

        .btn-eye:hover {
            color: #0d9488;
            background-color: #ffffff;
        }
    </style>
</head>

<body class="p-3">

    <div class="login-card p-4 p-sm-5">
        <div class="text-center mb-4">
            <div class="bg-primary text-white rounded-4 d-inline-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 52px; height: 52px; font-size: 1.5rem;">
                <i class="bi bi-safe2-fill"></i>
            </div>
            <h4 class="fw-bold mb-1">Loker<span style="color: #0d9488;">Lib</span></h4>
            <p class="text-muted small mb-0">Masuk sebagai petugas meja layanan</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger border-0 rounded-3 small py-2 mb-3">
                <i class="bi bi-exclamation-circle-fill me-1"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
            <div class="mb-3">
                <label class="form-label small fw-semibold">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-person"></i></span>
                    <input type="text"
                        name="username"
                        class="form-control border-start-0"
                        value="<?= htmlspecialchars($old_username) ?>"
                        required
                        <?= $old_username === '' ? 'autofocus' : '' ?>>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-semibold">Kata Sandi</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                    <input type="password"
                        name="password"
                        id="inputPassword"
                        class="form-control border-start-0 border-end-0"
                        required
                        <?= $old_username !== '' ? 'autofocus' : '' ?>>
                    <button type="button" class="btn btn-eye" id="togglePassword" title="Tampilkan / Sembunyikan Kata Sandi">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2">
                Masuk ke Sistem <i class="bi bi-arrow-right ms-1"></i>
            </button>
        </form>
    </div>

    <script>
        // Fitur Show / Hide Password (Ikon Mata)
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('inputPassword');
        const eyeIcon = document.getElementById('eyeIcon');

        toggleBtn.addEventListener('click', function() {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            eyeIcon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    </script>

</body>

</html>