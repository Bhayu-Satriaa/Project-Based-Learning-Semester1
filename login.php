<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login — Klinik Materna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #e8f4fd 0%, #fce4ec 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.12);
        }

        .brand-logo {
            font-size: 2rem;
            font-weight: 700;
            color: #0d6efd;
            letter-spacing: -1px;
        }

        .brand-logo span { color: #e91e8c; }

        .login-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
            margin-top: 8px;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px 16px;
            border: 1.5px solid #e0e0e0;
            font-size: 0.95rem;
            transition: border-color 0.2s;
        }

        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 3px rgba(13,110,253,0.1);
        }

        .input-group-text {
            border-radius: 10px 0 0 10px;
            background: #f8f9fa;
            border: 1.5px solid #e0e0e0;
            border-right: none;
            color: #6c757d;
        }

        .input-group .form-control {
            border-radius: 0 10px 10px 0;
            border-left: none;
        }

        .btn-login {
            background: linear-gradient(135deg, #0d6efd, #0099cc);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            font-size: 1rem;
            letter-spacing: 0.5px;
            transition: transform 0.15s, box-shadow 0.15s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(13,110,253,0.35);
        }

        .alert { border-radius: 10px; font-size: 0.9rem; }

        .divider { 
            border-top: 1.5px solid #f0f0f0; 
            margin: 24px 0 16px;
        }

        .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.75rem;
            background: #f0f7ff;
            color: #0d6efd;
            border-radius: 20px;
            padding: 4px 12px;
            margin-bottom: 24px;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <!-- Brand -->
        <div class="text-center mb-4">
            <div class="brand-logo">Materna<span>.</span></div>
            <div class="login-title">Admin Panel</div>
            <div class="mt-2">
                <span class="role-badge">
                    <i class="bi bi-shield-lock-fill"></i> Akses Terbatas
                </span>
            </div>
        </div>

        <!-- Alert error -->
        <?php if (isset($_GET['error'])): ?>
            <?php
            $msg = match ($_GET['error']) {
                'invalid' => 'Username atau password salah.',
                'session' => 'Sesi habis. Silakan login kembali.',
                default => 'Terjadi kesalahan.'
            };
            ?>
            <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span><?= $msg ?></span>
            </div>
        <?php endif; ?>

        <!-- Form -->
        <form action="proses_login.php" method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold small text-muted">USERNAME</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                    <input type="text" class="form-control" name="username" 
                           placeholder="Masukkan username" 
                           value="<?= htmlspecialchars($_GET['username'] ?? '') ?>"
                           required autocomplete="username">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold small text-muted">PASSWORD</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" class="form-control" name="password" 
                           placeholder="Masukkan password" 
                           required autocomplete="current-password">
                </div>
            </div>

            <button type="submit" class="btn btn-login btn-primary w-100 text-white">
                <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
            </button>
        </form>

        <div class="divider"></div>
        <p class="text-center text-muted small mb-0">
            <i class="bi bi-info-circle me-1"></i>
            Halaman ini hanya untuk staf klinik Materna.
        </p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>