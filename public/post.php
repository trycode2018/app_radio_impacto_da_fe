<?php
require_once __DIR__ . '/../includes/header.php';

$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM posts WHERE slug = ? AND published = 1 LIMIT 1");
$stmt->execute([$slug]);
$post = $stmt->fetch();

if (!$post) {
    http_response_code(404);
    echo '<div class="container my-5"><h1>Publicação não encontrada.</h1></div>';
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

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

$media = post_media_src($post);
?>
<div class="container my-5">
  <!-- Categoria -->
  <span class="badge bg-primary mb-3"><?php echo e(strtoupper($post['category'])); ?></span>

  <!-- Título -->
  <h1 class="fw-bold mb-3"><?php echo e($post['title']); ?></h1>

  <!-- Data de publicação -->
  <div class="text-muted mb-4">
    Publicado em <?php echo date('d/m/Y H:i', strtotime($post['published_at'] ?? $post['created_at'])); ?>
  </div>

  <!-- Mídia -->
  <?php if ($post['media_type']==='image' && $media): ?>
    <img src="<?php echo e($media); ?>" class="img-fluid rounded mb-4 shadow-sm" alt="<?php echo e($post['title']); ?>">

  <?php elseif ($post['media_type']==='audio' && $media): ?>
    <div class="mb-4 p-3 bg-light rounded shadow-sm">
      <audio controls class="w-100">
        <source src="<?php echo e($media); ?>" type="audio/mpeg">
      </audio>
    </div>

  <?php elseif ($post['media_type']==='video' && $media): ?>
    <?php if (strpos($media, 'youtube.com') !== false || strpos($media, 'youtu.be') !== false): ?>
      <div class="ratio ratio-16x9 mb-4 shadow-sm rounded">
        <iframe src="<?php echo e($media); ?>" title="YouTube video" allowfullscreen></iframe>
      </div>
    <?php else: ?>
      <video controls class="w-100 rounded mb-4 shadow-sm">
        <source src="<?php echo e($media); ?>" type="video/mp4">
      </video>
    <?php endif; ?>
  <?php endif; ?>

  <!-- Conteúdo -->
  <article class="lead" style="white-space:pre-wrap; line-height:1.8; font-size:1.1rem;">
    <?php echo nl2br(e($post['content'])); ?>
  </article>

  <!-- Botão voltar -->
  <div class="mt-4">
    <a href="news.php" class="btn btn-outline-primary rounded-pill">← Voltar às publicações</a>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
