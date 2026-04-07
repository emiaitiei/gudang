<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (current_user()) {
    redirect('index.php');
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify($_POST['csrf'] ?? null);

    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    $pdo = db();
    $stmt = $pdo->prepare("SELECT id_user, username, password, level FROM user WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $row = $stmt->fetch();

    if ($row && verify_password($password, (string)$row['password'])) {
        $_SESSION['user'] = [
            'id_user' => (int)$row['id_user'],
            'username' => (string)$row['username'],
            'level' => (string)$row['level'],
        ];
        // Regenerate session ID untuk mengurangi session fixation.
        session_regenerate_id(true);
        redirect('index.php');
    } else {
        $error = "Username atau password salah.";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Sistem Gudang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="public/css/style.css" rel="stylesheet">
</head>
<body class="login-bg">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-6">
            <div class="login-card p-4 border rounded-4 bg-white shadow-sm">
                <div class="text-center mb-3">
                    <div class="fw-bold text-primary fs-4">Sistem Gudang</div>
                    <div class="text-muted small">Login untuk mengakses aplikasi</div>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="post" action="login.php" class="needs-validation">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required autocomplete="username">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required autocomplete="current-password">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Masuk</button>
                    <div class="text-muted small mt-3">Default: gunakan akun dari tabel `user` di database.</div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>

