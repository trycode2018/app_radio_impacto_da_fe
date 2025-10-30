<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$stmt = $pdo->query("SELECT id, title, slug, category, type, published, created_at, published_at FROM posts ORDER BY created_at DESC");
$posts = $stmt->fetchAll();
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
    <h1 class="fw-bold mb-2">Publicações</h1>
    <a href="/radio/admin/post_new.php" class="btn btn-primary rounded-pill shadow-sm mb-2">+ Nova Publicação</a>
  </div>

  <div class="row g-4">
    <?php foreach ($posts as $p): ?>
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-lg rounded-4 border-0 hover-scale">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title fw-bold"><?php echo e($p['title']); ?></h5>
            <div class="mb-2">
              <span class="badge bg-info text-dark me-1"><?php echo e(strtoupper($p['category'])); ?></span>
              <span class="badge bg-secondary"><?php echo e(ucfirst($p['type'])); ?></span>
              <?php echo $p['published'] 
                ? '<span class="badge bg-success">Publicado</span>' 
                : '<span class="badge bg-warning text-dark">Rascunho</span>'; ?>
            </div>
            <div class="text-muted small mb-3">
              Criado em: <?php echo date('d/m/Y H:i', strtotime($p['created_at'])); ?>
            </div>
            <div class="mt-auto d-flex justify-content-between">
              <a href="/radio/admin/post_edit.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-primary rounded-pill">Editar</a>
              <a href="/radio/admin/post_delete.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Apagar esta publicação?');">Apagar</a>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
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

/* Responsividade */
@media (max-width: 767px) {
  .hover-scale {
    text-align: center;
  }
}
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
