<?php
require_once __DIR__ . '/../includes/header.php';

$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 9;
$offset = ($page - 1) * $perPage;

$total = (int)$pdo->query("SELECT COUNT(*) FROM posts WHERE published = 1")->fetchColumn();
$stmt = $pdo->prepare("
    SELECT id, title, slug, category, type, media_type, media_url,
           SUBSTRING(content,1,180) AS excerpt, created_at
    FROM posts
    WHERE published = 1
    ORDER BY COALESCE(published_at, created_at) DESC, created_at DESC
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll();

$totalPages = max(1, (int)ceil($total / $perPage));

// Função para resolver URL da mídia
function post_media_src(array $p): ?string {
    if (!empty($p['media_url'])) {
        $u = trim($p['media_url']);
        if (preg_match('~^https?://~i', $u)) return $u;
        if (strpos($u, '/uploads/') === 0) return '/radio/public' . $u;
        if (strpos($u, 'uploads/') === 0) return '/radio/public/' . $u;
        return '/radio/public/uploads/' . ltrim($u, '/');
    }
    return null;
}
?>

<div class="container my-5">
  <!-- Cabeçalho -->
  <div class="text-center mb-5">
    <h1 class="fw-bold text-brand"><i class="fa-regular fa-newspaper"></i> Notícias e Artigos</h1>
    <p class="text-muted">Fique por dentro das últimas novidades, mensagens e artigos da Rádio Impacto da Fé.</p>
  </div>

  <!-- Listagem de Posts -->
  <?php if (!$posts): ?>
    <div class="text-center text-muted py-5">
      <p class="mb-2">Ainda não há publicações.</p>
    </div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($posts as $p): ?>
        <?php $media = post_media_src($p); ?>
        <div class="col-md-6 col-lg-4">
          <div class="card h-100 border-0 shadow-lg rounded-4 overflow-hidden">
            <!-- Mídia -->
            <div class="position-relative">
              <?php if ($p['media_type'] === 'image' && $media): ?>
                <img src="<?php echo e($media); ?>" class="card-img-top" alt="<?php echo e($p['title']); ?>" style="object-fit:cover; height:200px;">
              <?php elseif ($p['media_type'] === 'video' && $media): ?>
                <video class="w-100" style="height:200px; object-fit:cover;" controls>
                  <source src="<?php echo e($media); ?>" type="video/mp4">
                  Seu navegador não suporta a reprodução de vídeo.
                </video>
              <?php elseif ($p['media_type'] === 'audio' && $media): ?>
                <div class="p-3 bg-light">
                  <audio class="w-100" controls>
                    <source src="<?php echo e($media); ?>" type="audio/mpeg">
                    Seu navegador não suporta o player de áudio.
                  </audio>
                </div>
              <?php endif; ?>

              <!-- Categoria no topo da imagem -->
              <span class="badge bg-primary position-absolute top-0 start-0 m-2 px-3 py-2 rounded-pill">
                <?php echo e(strtoupper($p['category'])); ?>
              </span>
            </div>

            <!-- Conteúdo -->
            <div class="card-body d-flex flex-column">
              <h5 class="card-title fw-bold mb-2"><?php echo e($p['title']); ?></h5>
              <p class="card-text text-muted flex-grow-1"><?php echo e($p['excerpt']); ?>...</p>

              <a href="post.php?slug=<?php echo e($p['slug']); ?>" class="btn btn-outline-primary rounded-pill mt-3 align-self-start">Ler mais</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <!-- Paginação -->
  <nav class="mt-5">
    <ul class="pagination justify-content-center">
      <?php for ($i=1; $i <= $totalPages; $i++): ?>
        <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
          <a class="page-link rounded-pill mx-1 shadow-sm" href="news.php?page=<?php echo $i; ?>">
            <?php echo $i; ?>
          </a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
