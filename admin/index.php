<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$totalPosts = (int)$pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$totalPublished = (int)$pdo->query("SELECT COUNT(*) FROM posts WHERE published = 1")->fetchColumn();

// Contar programas
$totalPrograms = (int)$pdo->query("SELECT COUNT(*) FROM programs")->fetchColumn();
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="container my-5">
  <h1 class="mb-5 text-center fw-bold text-primary">Painel Administrativo</h1>

  <div class="row g-4">
    <!-- Total de Publicações -->
    <div class="col-md-3">
      <div class="card shadow-lg border-0 rounded-4 h-100 p-4 hover-scale">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="text-uppercase text-muted fw-bold small">Total de Publicações</div>
            <div class="fs-2 fw-bold text-dark"><?php echo $totalPosts; ?></div>
          </div>
          <div class="fs-1 text-primary"><i class="bi bi-file-text"></i></div>
        </div>
        <div class="mt-3 text-end">
          <a href="/radio/admin/posts.php" class="btn btn-sm btn-primary rounded-pill shadow-sm">Gerir</a>
        </div>
      </div>
    </div>

    <!-- Publicadas -->
    <div class="col-md-3">
      <div class="card shadow-lg border-0 rounded-4 h-100 p-4 hover-scale">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="text-uppercase text-muted fw-bold small">Publicadas</div>
            <div class="fs-2 fw-bold text-success"><?php echo $totalPublished; ?></div>
          </div>
          <div class="fs-1 text-success"><i class="bi bi-check-circle"></i></div>
        </div>
        <div class="mt-3 text-end">
          <a href="/radio/admin/posts.php?filter=published" class="btn btn-sm btn-success rounded-pill shadow-sm">Ver Publicadas</a>
        </div>
      </div>
    </div>

    <!-- Programas -->
    <div class="col-md-3">
      <div class="card shadow-lg border-0 rounded-4 h-100 p-4 hover-scale">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="text-uppercase text-muted fw-bold small">Programas</div>
            <div class="fs-2 fw-bold text-info"><?php echo $totalPrograms; ?></div>
          </div>
          <div class="fs-1 text-info"><i class="bi bi-broadcast"></i></div>
        </div>
        <div class="mt-3 text-end">
          <a href="/radio/admin/programs.php" class="btn btn-sm btn-info rounded-pill shadow-sm">Gerir</a>
        </div>
      </div>
    </div>

    <!-- Sessão do Usuário -->
    <div class="col-md-3">
      <div class="card shadow-lg border-0 rounded-4 h-100 p-4 hover-scale">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="text-uppercase text-muted fw-bold small">Sessão</div>
            <div class="fw-bold text-dark"><?php echo e(current_user()['name']); ?></div>
          </div>
          <div class="fs-1 text-warning"><i class="bi bi-person-circle"></i></div>
        </div>
        <div class="mt-3 text-end">
          <a href="/radio/public/logout.php" class="btn btn-sm btn-outline-warning rounded-pill shadow-sm">Sair</a>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
/* Efeito hover nos cards */
.hover-scale {
  transition: transform 0.3s, box-shadow 0.3s;
}
.hover-scale:hover {
  transform: translateY(-5px);
  box-shadow: 0 15px 30px rgba(0,0,0,0.15);
}

/* Ícones do Bootstrap Icons */
.fs-1 i {
  display: flex;
  align-items: center;
  justify-content: center;
}

/* Responsividade extra */
@media (max-width: 767px) {
  .hover-scale {
    text-align: center;
  }
}
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
