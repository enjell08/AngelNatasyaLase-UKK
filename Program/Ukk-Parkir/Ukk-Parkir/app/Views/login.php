<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistem Parkir Nagoya Hill</title>
    <link rel="icon" type="image/png" href="<?= base_url('foto/icon.jpg') ?>">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #000000, #111111);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            border-radius: 20px;
            border: none;
            background: #1a1a1a;
            box-shadow: 0 10px 40px rgba(255, 215, 0, 0.15);
            overflow: hidden;
        }

        .login-header {
            background: linear-gradient(135deg, #FFD700, #ffcc00);
            text-align: center;
            padding: 25px;
        }

        .login-header img {
            width: 120px;
            margin-bottom: 10px;
        }

        .login-header h5,
        .login-header small {
            color: #000;
            font-weight: bold;
        }

        .card-body {
            background: #1a1a1a;
        }

        .form-label {
            color: #f1f1f1;
            font-weight: 500;
        }

        .form-control {
            background: #2a2a2a;
            border: 1px solid #444;
            color: #fff;
            border-radius: 10px;
            padding: 10px;
        }

        .form-control:focus {
            background: #2a2a2a;
            color: #fff;
            border-color: #FFD700;
            box-shadow: 0 0 0 0.2rem rgba(255, 215, 0, 0.25);
        }

        .btn-login {
            background-color: #ff0000;
            border: none;
            border-radius: 30px;
            font-weight: bold;
            padding: 10px;
            transition: 0.3s;
        }

        .btn-login:hover {
            background-color: #cc0000;
            transform: scale(1.03);
        }

        .footer-text {
            text-align: center;
            font-size: 12px;
            color: #aaa;
            margin-top: 15px;
        }

        .alert-danger {
            background: #3a1f1f;
            border: none;
            color: #ff6b6b;
        }
    </style>
</head>
<body>

<div class="card login-card">

    <div class="login-header">
        <img src="<?= base_url('foto/Nagoya-Hill.png') ?>" alt="Logo">
        <h5>Sistem Parkir</h5>
        <small>Nagoya Hill Superblock</small>
    </div>

    <div class="card-body p-4">

        <?php if(session()->getFlashdata('error')) : ?>
            <div class="alert alert-danger">
                <?= session()->getFlashdata('error'); ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('login/aksi_login') ?>" method="post">

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="pass" class="form-control" required>
            </div>

            <div class="mb-3 d-flex justify-content-center">
    <div class="g-recaptcha" 
         data-sitekey="6LdVpKQrAAAAAOxfcQDr563Fq3fiB8hd-RozhzjV"
         data-theme="dark">
    </div>
</div>

            <div class="d-grid">
                <button type="submit" class="btn btn-login text-white">
                    LOGIN
                </button>
            </div>

        </form>

        <div class="footer-text">
            © <?= date('Y'); ?> Nagoya Hill Superblock
        </div>

    </div>
</div>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>
</body>
</html>