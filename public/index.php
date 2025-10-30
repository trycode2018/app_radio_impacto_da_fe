<?php
require_once __DIR__ . '/../includes/header.php';

// Buscar 6 posts mais recentes
$stmt = $pdo->query("
  SELECT id, title, slug, category, type, media_type, media_url,
         SUBSTRING(content,1,180) AS excerpt, created_at
  FROM posts
  WHERE published = 1
  ORDER BY COALESCE(published_at, created_at) DESC, created_at DESC
  LIMIT 6
"); 
$posts = $stmt->fetchAll();

// Resolver URL da mídia do post
function post_media_src(array $p): ?string {
    if (!empty($p['media_url'])) {
        $u = trim($p['media_url']);
        if (preg_match('~^https?://~i', $u)) return $u;                   // URL externa
        if (strpos($u, '/uploads/') === 0) return '/radio/public' . $u;  // já começa com /uploads/
        if (strpos($u, 'uploads/') === 0)   return '/radio/public/' . $u;// começa com uploads/
        return '/radio/public/uploads/' . ltrim($u, '/');                 // fallback
    }
    return null;
}
?>

<!-- Slider/Hero -->
<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="/radio/images/slide6.png" class="d-block w-100" alt="Sintonize fé e esperança">
      <div class="carousel-caption d-none d-md-block">
        <h2 class="fw-bold">Sintonize fé e esperança</h2>
        <p>Programação 24h com louvor e Palavra.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="/radio/images/slide5.png" class="d-block w-100" alt="Louvor 24 horas">
      <div class="carousel-caption d-none d-md-block">
        <h2 class="fw-bold">Louvor 24 horas</h2>
        <p>Acompanhe a transmissão ao vivo da nossa rádio.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="/radio/images/slide7.jpg" class="d-block w-100" alt="Notícias e Pregações">
      <div class="carousel-caption d-none d-md-block">
        <h2 class="fw-bold">Notícias e Pregações</h2>
        <p>Conteúdos que edificam sua fé.</p>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<!-- Player ao vivo em seção própria -->
<section class="py-5 bg-light live-player text-center">
  <div class="container">
    <h2 class="fw-bold mb-3">Transmissão ao Vivo</h2>
    <div class="player-box bg-white p-3 rounded-4 shadow mx-auto">
      <audio controls preload="none" style="width:100%;">
        <source src="<?php echo e($config['app']['stream_url']); ?>" type="audio/mpeg">
        Seu navegador não suporta o player de áudio.
      </audio>
    </div>
  </div>
</section>

<!-- Últimas Publicações -->
<div class="container my-5">
  <h2 class="mb-4 text-center text-primary">Últimas Publicações</h2>

  <?php if (!$posts): ?>
    <div class="text-center text-muted py-5">
      <p class="mb-2">Ainda não há publicações.</p>
      <a class="btn btn-sm btn-outline-primary" href="<?= e(url('news.php')) ?>">Ver notícias</a>
    </div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($posts as $p): ?>
        <?php $media = post_media_src($p); ?>
        <div class="col-md-6 col-lg-4">
          <div class="card h-100 border-0 shadow-lg rounded-4 overflow-hidden">

            <!-- Mídia do Post -->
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
                <a href="post.php?slug=<?php echo e($p['slug']); ?>" 
                class="btn btn-outline-primary rounded-pill mt-3 align-self-start">
                Ler mais
                </a>

            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?> 
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
