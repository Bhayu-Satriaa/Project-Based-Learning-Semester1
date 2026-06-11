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
            background: linear-gradient(135deg, #FFF5F0 0%, #FCEEF2 100%);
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
            box-shadow: 0 20px 60px rgba(92,45,59,0.15);
        }

        .brand-logo {
            font-size: 2rem;
            font-weight: 700;
            color: var(--rose, #8B4C5C);
            letter-spacing: -1px;
        }

        .brand-logo span { color: var(--blush, #C98B94); }

        .login-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--deep, #5C2D3B);
            margin-top: 8px;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px 16px;
            border: 1.5px solid var(--border, #F0E0E4);
            font-size: 0.95rem;
            transition: border-color 0.2s;
        }

        .form-control:focus {
            border-color: var(--blush, #C98B94);
            box-shadow: 0 0 0 3px rgba(201,139,148,0.15);
        }

        .input-group-text {
            border-radius: 10px 0 0 10px;
            background: var(--blush-bg, #FCEEF2);
            border: 1.5px solid var(--border, #F0E0E4);
            border-right: none;
            color: var(--rose, #8B4C5C);
        }

        .input-group .form-control {
            border-radius: 0 10px 10px 0;
            border-left: none;
        }

        .btn-login {
            background: linear-gradient(135deg, var(--rose, #8B4C5C), var(--deep, #5C2D3B));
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
            box-shadow: 0 8px 20px rgba(139,76,92,0.35);
            background: linear-gradient(135deg, var(--deep, #5C2D3B), var(--dark, #3D1F2A));
        }

        .alert { border-radius: 10px; font-size: 0.9rem; }

        .divider { 
            border-top: 1.5px solid var(--border, #F0E0E4); 
            margin: 24px 0 16px;
        }

        .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.75rem;
            background: var(--blush-bg, #FCEEF2);
            color: var(--rose, #8B4C5C);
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