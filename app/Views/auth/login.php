<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            background: white;
            border-radius: 14px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
            padding: 40px;
            width: 100%;
            max-width: 400px;
        }

        .login-title {
            text-align: center;
            font-weight: 600;
            margin-bottom: 25px;
            color: #1e293b;
        }

        .form-control {
            height: 45px;
            border-radius: 8px;
        }

        .input-group-text {
            background: #f1f5f9;
            border-radius: 8px 0 0 8px;
        }

        .btn-login {
            width: 100%;
            height: 45px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            font-weight: 600;
            border-radius: 8px;
            transition: 0.2s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            color: #fff;
        }

        .login-footer {
            text-align: center;
            font-size: 13px;
            margin-top: 15px;
            color: #64748b;
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="login-title">
            <h4 class="mb-1">Welcome Back</h4>
            <small class="text-muted">Silakan login ke akun Anda</small>
        </div>

        <!-- ERROR GLOBAL -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger py-2">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <!-- FORM -->
        <form method="post" action="/auth/processLogin">

            <!-- USERNAME -->
            <div class="mb-3">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-person"></i>
                    </span>
                    <input type="text"
                        name="username"
                        class="form-control <?= session('errors.username') ? 'is-invalid' : '' ?>"
                        value="<?= old('username') ?>"
                        placeholder="Masukkan username">
                </div>
                <div class="invalid-feedback d-block">
                    <?= session('errors.username') ?>
                </div>
            </div>

            <!-- PASSWORD -->
            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input type="password"
                        name="password"
                        class="form-control <?= session('errors.password') ? 'is-invalid' : '' ?>"
                        placeholder="Masukkan password">
                    <span class="input-group-text" style="cursor:pointer" onclick="togglePassword()">
                        <i class="bi bi-eye"></i>
                    </span>
                </div>
                <div class="invalid-feedback d-block">
                    <?= session('errors.password') ?>
                </div>
            </div>

            <!-- BUTTON -->
            <button type="submit" class="btn btn-login text-white">
                Login
            </button>

        </form>

        <div class="login-footer">
            © <?= date('Y') ?> InvoiceApp
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function togglePassword() {
            const input = document.querySelector('[name="password"]');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>

</html>