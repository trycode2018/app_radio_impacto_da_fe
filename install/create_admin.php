<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!$name || !$email || !$password) {
        $msg = 'Preencha todos os campos.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?,?,?, "admin")');
        try {
            $stmt->execute([$name, $email, $hash]);
            $ok = true;
        } catch (PDOException $e) {
            $msg = 'Erro: ' . e($e->getMessage());
        }
    }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Instalação — Criar Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width:640px;">
  <h1 class="mb-3">Instalação — Criar primeiro usuário administrador</h1>
  <?php if (!empty($ok)): ?>
    <div class="alert alert-success">Usuário criado com sucesso. Agora você pode <a href="/public/login.php">fazer login</a>.</div>
  <?php elseif (!empty($msg)): ?>
    <div class="alert alert-danger"><?php echo $msg; ?></div>
  <?php endif; ?>
  <div class="card p-4">
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Nome</label>
        <input type="text" class="form-control" name="name" required>
      </div>
      <div class="mb-3">
        <label class="form-label">E-mail</label>
        <input type="email" class="form-control" name="email" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Palavra-passe</label>
        <input type="password" class="form-control" name="password" required>
      </div>
      <button class="btn btn-primary">Criar Admin</button>
    </form>
  </div>
  <p class="text-muted mt-3">Após criar o usuário, apague ou proteja a pasta <code>install/</code>.</p>
</div>
</body>
</html>
