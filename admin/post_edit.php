<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();

$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();
if (!$post) {
    http_response_code(404);
    die('Publicação não encontrada.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? 'geral');
    $type = trim($_POST['type'] ?? 'article');
    $content = trim($_POST['content'] ?? '');
    $published = isset($_POST['published']) ? 1 : 0;
    $media_type = trim($_POST['media_type'] ?? 'none');
    $media_url = trim($_POST['media_url'] ?? '');

    // Upload de arquivo opcional
    if (isset($_FILES['media_file']) && $_FILES['media_file']['error'] === UPLOAD_ERR_OK) {
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'audio/mpeg' => 'mp3',
            'video/mp4'  => 'mp4'
        ];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $_FILES['media_file']['tmp_name']);
        finfo_close($finfo);
        if (isset($allowed[$mime])) {
            if ($_FILES['media_file']['size'] <= 20*1024*1024) {
                $ext = $allowed[$mime];
                $dir = __DIR__ . '/uploads/';
                if (!is_dir($dir)) mkdir($dir, 0775, true);
                $filename = uniqid('m_') . '.' . $ext;
                $dest = $dir . $filename;
                if (move_uploaded_file($_FILES['media_file']['tmp_name'], $dest)) {
                    $media_url = '/admin/uploads/' . $filename;
                    if ($mime === 'image/jpeg' || $mime === 'image/png') $media_type = 'image';
                    if ($mime === 'audio/mpeg') $media_type = 'audio';
                    if ($mime === 'video/mp4') $media_type = 'video';
                }
            } else {
                $error = 'Arquivo muito grande (máx. 20MB).';
            }
        } else {
            $error = 'Tipo de arquivo não permitido.';
        }
    }

    if (!$error) {
        $slug = slugify($title);
        $stmt = $pdo->prepare("UPDATE posts SET title=?, slug=?, category=?, type=?, content=?, media_type=?, media_url=?, published=?, published_at=? WHERE id=?");
        $pubAt = $published ? ($post['published_at'] ?: date('Y-m-d H:i:s')) : null;
        $stmt->execute([$title, $slug, $category, $type, $content, $media_type, $media_url, $published, $pubAt, $id]);
        header('Location: /admin/posts.php');
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="container my-5" style="max-width:900px;">
  <h1 class="mb-3">Editar Publicação</h1>
  <?php if ($error): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data" class="card p-4 shadow-lg rounded-4 border-0 bg-light">
  <?php echo csrf_field(); ?>
  <div class="row g-4">

    <div class="col-md-8">
      <label class="form-label fw-semibold">
        <i class="fas fa-heading me-2 text-secondary"></i> Título
      </label>
      <input type="text" class="form-control form-control-lg rounded-3 border-0 shadow-sm" 
             name="title" value="<?php echo e($post['title']); ?>" required>
    </div>

    <div class="col-md-4">
      <label class="form-label fw-semibold">
        <i class="fas fa-folder-open me-2 text-secondary"></i> Categoria
      </label>
      <input type="text" class="form-control form-control-lg rounded-3 border-0 shadow-sm" 
             name="category" value="<?php echo e($post['category']); ?>" required>
    </div>

    <div class="col-md-4">
      <label class="form-label fw-semibold">
        <i class="fas fa-list me-2 text-secondary"></i> Tipo
      </label>
      <select class="form-select form-select-lg rounded-3 border-0 shadow-sm" name="type">
        <option value="news" <?php echo $post['type']==='news'?'selected':''; ?>>Notícia</option>
        <option value="article" <?php echo $post['type']==='article'?'selected':''; ?>>Artigo</option>
        <option value="sermon" <?php echo $post['type']==='sermon'?'selected':''; ?>>Pregação</option>
      </select>
    </div>

    <div class="col-12">
      <label class="form-label fw-semibold">
        <i class="fas fa-align-left me-2 text-secondary"></i> Conteúdo
      </label>
      <textarea class="form-control form-control-lg rounded-3 border-0 shadow-sm" 
                name="content" rows="8" required><?php echo e($post['content']); ?></textarea>
    </div>

    <div class="col-md-4">
      <label class="form-label fw-semibold">
        <i class="fas fa-link me-2 text-secondary"></i> Mídia (link externo)
      </label>
      <input type="url" class="form-control form-control-lg rounded-3 border-0 shadow-sm" 
             name="media_url" value="<?php echo e($post['media_url']); ?>">
    </div>

    <div class="col-md-4">
      <label class="form-label fw-semibold">
        <i class="fas fa-upload me-2 text-secondary"></i> Upload de arquivo (opcional)
      </label>
      <input type="file" class="form-control form-control-lg rounded-3 border-0 shadow-sm" 
             name="media_file" accept=".jpg,.jpeg,.png,.mp3,.mp4">
    </div>

    <div class="col-md-4">
      <label class="form-label fw-semibold">
        <i class="fas fa-photo-video me-2 text-secondary"></i> Tipo de mídia
      </label>
      <select class="form-select form-select-lg rounded-3 border-0 shadow-sm" name="media_type">
        <option value="none" <?php echo $post['media_type']==='none'?'selected':''; ?>>Nenhuma</option>
        <option value="image" <?php echo $post['media_type']==='image'?'selected':''; ?>>Imagem</option>
        <option value="audio" <?php echo $post['media_type']==='audio'?'selected':''; ?>>Áudio</option>
        <option value="video" <?php echo $post['media_type']==='video'?'selected':''; ?>>Vídeo</option>
      </select>
    </div>

    <div class="col-12 form-check mt-3">
      <input class="form-check-input" type="checkbox" id="pub" name="published" <?php echo $post['published']?'checked':''; ?>>
      <label class="form-check-label fw-semibold" for="pub">
        <i class="fas fa-bullhorn me-2 text-secondary"></i> Publicado
      </label>
    </div>

    <div class="col-12 text-end mt-4">
      <button class="btn btn-brand px-4 py-2 rounded-pill fw-semibold shadow-sm me-2">
        <i class="fas fa-save me-2"></i> Salvar
      </button>
      <a href="/radio/admin/posts.php" class="btn btn-outline-secondary px-4 py-2 rounded-pill shadow-sm">
        <i class="fas fa-times me-2"></i> Cancelar
      </a>
    </div>

  </div>
</form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
