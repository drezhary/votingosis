<?php
// Tampilan saja. Proses login belum dibuat.
// Nanti isi $error dengan pesan kegagalan (mis. "Username atau kata sandi salah.").
$error = $error ?? null;
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Panitia - Pemilihan Ketua OSIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .login-admin {
            min-height: 100vh;
        }

        .login-side {
            background: var(--ink);
            color: #dbe7e5;
        }

        .login-side h2 {
            color: #fff;
        }

        .login-card {
            max-width: 400px;
            width: 100%;
        }
    </style>
</head>

<body>
    <div class="row g-0 login-admin">

        <!-- Panel samping (hanya desktop) -->
        <aside class="col-lg-5 login-side d-none d-lg-flex flex-column justify-content-between p-5">
            <div>
                <strong class="fs-5">Pemilihan Ketua OSIS</strong>
                <div style="color:#9fbab7">Panel Panitia</div>
            </div>
            <div>
                <h2 class="h3 fw-bold mb-3">Kelola pemilihan dari satu tempat.</h2>
                <p class="mb-0" style="color:#c3d6d3">Atur kandidat, data pemilih, jadwal, dan pantau perolehan suara selama pemilihan berlangsung.</p>
            </div>
            <small style="color:#9fbab7">Khusus panitia penyelenggara.</small>
        </aside>

        <!-- Form login -->
        <main class="col-lg-7 d-flex align-items-center justify-content-center p-3">
            <div class="login-card panel p-4 p-sm-5 my-4">
                <div class="d-lg-none mb-4">
                    <strong>Pemilihan Ketua OSIS</strong>
                    <div class="text-secondary small">Panel Panitia</div>
                </div>

                <h1 class="h4 fw-bold mb-1">Masuk sebagai panitia</h1>
                <p class="text-secondary mb-4">Gunakan akun admin yang diberikan penyelenggara.</p>

                <?php if ($error): ?>
                    <div class="alert alert-danger d-flex gap-2 align-items-start" role="alert">
                        <i class="bi bi-exclamation-circle mt-1"></i>
                        <div><?= htmlspecialchars($error) ?></div>
                    </div>
                <?php endif; ?>

                <form method="post" action="login-process.php">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="username">Username</label>
                        <input id="username" name="username" class="form-control form-control-lg" autocomplete="username" required autofocus>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold" for="password">Kata sandi</label>
                        <div class="input-group input-group-lg">
                            <input id="password" name="password" type="password" class="form-control" autocomplete="current-password" required>
                            <button type="button" class="btn btn-outline-secondary" id="tombolLihat" aria-label="Tampilkan kata sandi" aria-pressed="false">
                                <i class="bi bi-eye" id="ikonLihat"></i>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100">Masuk</button>
                </form>

                <hr class="my-4">
                <a href="vote/login.php" class="small text-decoration-none">
                    <i class="bi bi-arrow-left"></i> Saya pemilih, bukan panitia
                </a>
            </div>
        </main>
    </div>

    <script>
        // Tampilkan/sembunyikan kata sandi (murni tampilan)
        const pw = document.getElementById('password');
        const tombol = document.getElementById('tombolLihat');
        const ikon = document.getElementById('ikonLihat');
        tombol.addEventListener('click', () => {
            const terlihat = pw.type === 'text';
            pw.type = terlihat ? 'password' : 'text';
            ikon.className = terlihat ? 'bi bi-eye' : 'bi bi-eye-slash';
            tombol.setAttribute('aria-pressed', String(!terlihat));
            tombol.setAttribute('aria-label', terlihat ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>