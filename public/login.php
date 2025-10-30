<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if (do_login($pdo, $email, $password)) {
        header('Location: /radio/admin/');
        exit;
    } else {
        $error = 'Credenciais inválidas.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Área Restrita - Rádio</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #ff6600, #cc3300);
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
      font-family: "Segoe UI", sans-serif;
    }
    .login-card {
      width: 100%;
      max-width: 420px;
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
      padding: 2rem;
      animation: fadeIn 0.6s ease;
    }
    .login-card h1 {
      font-size: 1.8rem;
      text-align: center;
      margin-bottom: 1rem;
      color: #cc3300;
      font-weight: 700;
    }
    .brand-header {
      text-align: center;
      font-weight: 600;
      color: #555;
      margin-bottom: 1.5rem;
    }
    .btn-brand {
      background: #cc3300;
      color: #fff;
      font-weight: 600;
      transition: 0.3s;
    }
    .btn-brand:hover {
      background: #ff6600;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <div class="login-card">
    <h1>Admin Rádio</h1>
    <div class="brand-header">Área Restrita</div>
    <?php if ($error): ?>
      <div class="alert alert-danger text-center py-2"><?php echo e($error); ?></div>
    <?php endif; ?>
    <form method="post">
      <?php echo csrf_field(); ?>
      <div class="mb-3">
        <label class="form-label">E-mail</label>
        <input type="email" class="form-control" name="email" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Palavra-passe</label>
        <input type="password" class="form-control" name="password" required>
      </div>
      <button class="btn btn-brand w-100">Entrar</button>
    </form>
  </div>
</body>
</html>
