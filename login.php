<?php
session_start();
require_once __DIR__ . '/config/database.php';

// Path absolut folder proyek agar anti redirect loop
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');

if (isset($_SESSION['user_id'])) {
    header("Location: " . $base . "/index.php");
    exit;
}

// Otomatis buat tabel users jika belum ada
$pdo->exec("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('owner', 'admin', 'cashier') NOT NULL DEFAULT 'cashier',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB");

// Pastikan akun Owner default tersedia
$has_user = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
if (!$has_user) {
    $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)")
        ->execute(['Pemilik Usaha', 'owner@milah.local', password_hash('admin123', PASSWORD_DEFAULT), 'owner']);
}

$error = '';
$email_val = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email_val = trim($_POST['email'] ?? '');
    $pass      = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email_val]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        header("Location: " . $base . "/index.php");
        exit;
    } else {
        $error = "Email atau kata sandi tidak cocok. Silakan periksa kembali.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — CoreRetail</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #1F303B;
            --navy-deep: #142129;
            --teal: #34736F;
            --teal-hover: #285C58;
            --bg: #F3F4F1;
            --surface: #FFFFFF;
            --surface-soft: #F7F8F5;
            --border: #DEE2DC;
            --gold: #D5B77A;
            --text: #1E2930;
            --muted: #647078;
            --danger: #A63A3A;
            --danger-bg: #FCF0F0;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; }
        body {
            min-height: 100vh;
            background-color: var(--bg);
            background-image:
                radial-gradient(circle at 12% 18%, rgba(52, 115, 111, 0.08) 0%, transparent 40%),
                radial-gradient(circle at 88% 82%, rgba(213, 183, 122, 0.12) 0%, transparent 42%);
            display: flex; align-items: center; justify-content: center;
            padding: 24px; color: var(--text); -webkit-font-smoothing: antialiased;
        }
        .auth-shell {
            width: 100%; max-width: 960px; background: var(--surface);
            border: 1px solid var(--border); border-radius: 20px;
            box-shadow: 0 24px 60px rgba(31, 48, 59, 0.11), 0 4px 14px rgba(31, 48, 59, 0.04);
            display: grid; grid-template-columns: 1.08fr 0.92fr; overflow: hidden;
        }
        .brand-panel {
            position: relative; background: linear-gradient(155deg, var(--navy) 0%, var(--navy-deep) 100%);
            color: #E6ECEF; padding: 44px 40px;
            display: flex; flex-direction: column; justify-content: space-between; overflow: hidden;
        }
        .brand-panel::before {
            content: ''; position: absolute; inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.055) 1px, transparent 1px);
            background-size: 22px 22px; pointer-events: none;
        }
        .brand-panel::after {
            content: ''; position: absolute; width: 320px; height: 320px; border-radius: 50%;
            background: radial-gradient(circle, rgba(52, 115, 111, 0.35) 0%, transparent 70%);
            right: -90px; bottom: -90px; pointer-events: none;
        }
        .brand-top, .brand-middle, .brand-bottom { position: relative; z-index: 1; }
        .brand-header { display: flex; align-items: center; gap: 13px; }
        .brand-mark {
            width: 42px; height: 42px; border-radius: 11px;
            background: linear-gradient(145deg, #3B827E 0%, #2A5E5B 100%);
            border: 1.5px solid var(--gold); display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 19px; color: #fff; box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
        }
        .brand-title { font-size: 16.5px; font-weight: 800; color: #fff; letter-spacing: 0.6px; line-height: 1.15; }
        .brand-sub { font-size: 10.5px; font-weight: 600; color: var(--gold); letter-spacing: 1px; text-transform: uppercase; margin-top: 2px; display: block; }
        .brand-middle { margin: 44px 0; }
        .brand-middle h1 { font-size: 27px; font-weight: 700; line-height: 1.28; letter-spacing: -0.4px; color: #fff; margin-bottom: 14px; }
        .brand-middle h1 span { color: var(--gold); }
        .brand-desc { font-size: 13.5px; line-height: 1.6; color: #A9B8C2; margin-bottom: 26px; max-width: 380px; }
        .feature-list { display: grid; gap: 13px; }
        .feature-item { display: flex; align-items: center; gap: 12px; font-size: 13px; color: #D6E0E5; }
        .feature-icon {
            width: 32px; height: 32px; border-radius: 8px;
            background: rgba(255, 255, 255, 0.07); border: 1px solid rgba(255, 255, 255, 0.1);
            display: flex; align-items: center; justify-content: center; color: var(--gold); flex-shrink: 0;
        }
        .feature-icon svg { width: 16px; height: 16px; }
        .brand-bottom { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; padding-top: 20px; border-top: 1px solid rgba(255, 255, 255, 0.09); }
        .meta-pill { background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 10px; padding: 10px 13px; }
        .meta-pill small { display: block; font-size: 10px; text-transform: uppercase; letter-spacing: 0.7px; color: #8CA0AC; font-weight: 600; margin-bottom: 2px; }
        .meta-pill strong { font-size: 12px; color: #fff; display: flex; align-items: center; gap: 6px; }
        .dot-live { width: 7px; height: 7px; border-radius: 50%; background: #4FD1C5; box-shadow: 0 0 0 3px rgba(79, 209, 197, 0.22); }
        .form-panel { padding: 48px 42px; display: flex; flex-direction: column; justify-content: center; background: var(--surface); }
        .form-head { margin-bottom: 28px; }
        .form-head h2 { font-size: 22px; font-weight: 700; color: var(--navy); letter-spacing: -0.3px; margin-bottom: 6px; }
        .form-head p { font-size: 13px; color: var(--muted); line-height: 1.5; }
        .alert-err {
            display: flex; align-items: flex-start; gap: 10px; padding: 11px 14px; border-radius: 10px;
            background: var(--danger-bg); border: 1px solid #EDCACA; color: var(--danger);
            font-size: 12.5px; font-weight: 500; margin-bottom: 18px;
        }
        .alert-err svg { width: 17px; height: 17px; flex-shrink: 0; margin-top: 1px; }
        .field { margin-bottom: 16px; }
        .field label { display: block; font-size: 12px; font-weight: 600; color: #3D4A52; margin-bottom: 6px; }
        .input-wrap { position: relative; }
        .input-icon { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); width: 17px; height: 17px; color: #8E99A0; pointer-events: none; }
        .input-wrap input {
            width: 100%; padding: 11.5px 42px 11.5px 40px; font-size: 13.5px; color: var(--text);
            background: #FBFCFA; border: 1px solid var(--border); border-radius: 10px; outline: none;
            transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
        }
        .input-wrap input:focus { background: #fff; border-color: var(--teal); box-shadow: 0 0 0 3.5px rgba(52, 115, 111, 0.14); }
        .toggle-pass {
            position: absolute; right: 10px; top: 50%; transform: translateY(-50%);
            background: transparent; border: none; cursor: pointer; color: #7E8A91; padding: 5px;
            border-radius: 6px; display: flex; align-items: center; justify-content: center;
        }
        .toggle-pass:hover { color: var(--navy); background: #EFF1ED; }
        .toggle-pass svg { width: 17px; height: 17px; }
        .btn-submit {
            width: 100%; margin-top: 8px; padding: 12.5px 18px; border: none; border-radius: 10px;
            background: var(--teal); color: #fff; font-size: 13.5px; font-weight: 700; letter-spacing: 0.2px;
            cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            box-shadow: 0 6px 16px rgba(52, 115, 111, 0.26); transition: background 0.18s ease, transform 0.12s ease;
        }
        .btn-submit:hover { background: var(--teal-hover); transform: translateY(-1px); }
        .btn-submit svg { width: 16px; height: 16px; }
        .foot-note { margin-top: 28px; text-align: center; font-size: 11px; color: #8A959C; }
        @media (max-width: 820px) {
            body { padding: 14px; }
            .auth-shell { grid-template-columns: 1fr; max-width: 440px; }
            .brand-panel { padding: 28px 26px; }
            .brand-middle { margin: 22px 0 18px; }
            .brand-middle h1 { font-size: 21px; }
            .brand-desc, .feature-list, .brand-bottom { display: none; }
            .form-panel { padding: 30px 26px; }
        }
    </style>
</head>
<body>

<div class="auth-shell">
    <section class="brand-panel">
        <div class="brand-top">
            <div class="brand-header">
                <div class="brand-mark">C</div>
                <div>
                    <div class="brand-title">CoreRetail</div>
                    <span class="brand-sub">Enterprise Retail</span>
                </div>
            </div>
        </div>

        <div class="brand-middle">
            <h1>Satu sistem terpadu untuk <span>kasir, stok, dan keuangan.</span></h1>
            <p class="brand-desc">Dirancang dengan fokus efisiensi kerja operasional, pencatatan inventori real-time, serta laporan laba rugi yang akurat.</p>
            <div class="feature-list">
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                    </div>
                    <span>Point of Sale cepat dengan dukungan barcode & struk</span>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline></svg>
                    </div>
                    <span>Manajemen Supplier, Purchase Order & Stock Ledger</span>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                    </div>
                    <span>Hak akses berbasis peran (Owner, Admin, & Kasir)</span>
                </div>
            </div>
        </div>

        <div class="brand-bottom">
            <div class="meta-pill">
                <small>Status Sistem</small>
                <strong><span class="dot-live"></span> Terhubung Lokal</strong>
            </div>
            <div class="meta-pill">
                <small>Kontrol Akses</small>
                <strong>Multi-Role RBAC</strong>
            </div>
        </div>
    </section>

    <section class="form-panel">
        <div class="form-head">
            <h2>Selamat datang kembali</h2>
            <p>Masuk menggunakan akun CoreRetail Anda untuk melanjutkan ke dashboard.</p>
        </div>

        <?php if ($error): ?>
            <div class="alert-err">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                <span><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" id="loginForm">
            <div class="field">
                <label for="email">Email Akun</label>
                <div class="input-wrap">
                    <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                    <input type="email" id="email" name="email" autocomplete="email" required autofocus
                           value="<?= htmlspecialchars($email_val, ENT_QUOTES, 'UTF-8') ?>"
                           placeholder="nama@coreretail.local">
                </div>
            </div>

            <div class="field">
                <label for="password">Kata Sandi</label>
                <div class="input-wrap">
                    <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    <input type="password" id="password" name="password" autocomplete="current-password" required placeholder="Masukkan kata sandi">
                    <button type="button" class="toggle-pass" onclick="togglePassword()" title="Tampilkan / sembunyikan kata sandi" aria-label="Tampilkan kata sandi">
                        <svg id="eyeIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-submit" id="submitBtn">
                <span>Masuk ke Workspace</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </button>
        </form>

        <div class="foot-note">&copy; <?= date('Y') ?> CoreRetail · Workspace Retail Terintegrasi</div>
    </section>
</div>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const icon  = document.getElementById('eyeIcon');
        const show  = input.type === 'password';
        input.type  = show ? 'text' : 'password';
        icon.innerHTML = show
            ? '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>'
            : '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
    }
    document.getElementById('loginForm').addEventListener('submit', function () {
        const btn = document.getElementById('submitBtn');
        btn.style.opacity = '0.85';
        btn.querySelector('span').textContent = 'Memverifikasi...';
    });
</script>
</body>
</html>