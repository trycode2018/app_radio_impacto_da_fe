<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_login();

$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM programs WHERE id = ?");
$stmt->execute([$id]);
$program = $stmt->fetch();

if (!$program) {
    http_response_code(404);
    die('Programa não encontrado.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title       = trim($_POST['title'] ?? '');
    $presenter   = trim($_POST['presenter'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $day_of_week = trim($_POST['day_of_week'] ?? '');
    $start_time  = trim($_POST['start_time'] ?? '');
    $end_time    = trim($_POST['end_time'] ?? '');

    if ($title && $presenter && $day_of_week && $start_time && $end_time) {
        $stmt = $pdo->prepare("UPDATE programs 
                               SET title=?, presenter=?, description=?, day_of_week=?, start_time=?, end_time=? 
                               WHERE id=?");
        $stmt->execute([$title, $presenter, $description, $day_of_week, $start_time, $end_time, $id]);
        header('Location: /admin/programs.php');
        exit;
    } else {
        $error = "Por favor, preencha todos os campos obrigatórios.";
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container my-5" style="max-width:900px;">
  <h1 class="mb-3">Editar Programa</h1>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?php echo e($error); ?></div>
  <?php endif; ?>

  <form method="post" class="card p-4 shadow-lg rounded-4 border-0 bg-light">
    <?php echo csrf_field(); ?>
    <div class="row g-4">

      <div class="col-md-6">
        <label class="form-label fw-semibold">
          <i class="fas fa-heading me-2 text-secondary"></i> Título
        </label>
        <input type="text" class="form-control form-control-lg rounded-3 border-0 shadow-sm"
               name="title" value="<?php echo e($program['title']); ?>" required>
      </div>

      <div class="col-md-6">
        <label class="form-label fw-semibold">
          <i class="fas fa-user-tie me-2 text-secondary"></i> Apresentador
        </label>
        <input type="text" class="form-control form-control-lg rounded-3 border-0 shadow-sm"
               name="presenter" value="<?php echo e($program['presenter']); ?>" required>
      </div>

      <div class="col-12">
        <label class="form-label fw-semibold">
          <i class="fas fa-align-left me-2 text-secondary"></i> Descrição
        </label>
        <textarea class="form-control form-control-lg rounded-3 border-0 shadow-sm"
                  name="description" rows="5"><?php echo e($program['description']); ?></textarea>
      </div>

      <div class="col-md-4">
        <label class="form-label fw-semibold">
          <i class="fas fa-calendar-day me-2 text-secondary"></i> Dia da Semana
        </label>
        <select class="form-select form-select-lg rounded-3 border-0 shadow-sm" name="day_of_week" required>
          <?php
          $dias = ["Segunda","Terça","Quarta","Quinta","Sexta","Sábado","Domingo"];
          foreach ($dias as $dia): ?>
            <option value="<?php echo $dia; ?>" <?php echo $program['day_of_week']===$dia?'selected':''; ?>>
              <?php echo $dia; ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label fw-semibold">
          <i class="fas fa-clock me-2 text-secondary"></i> Início
        </label>
        <input type="time" class="form-control form-control-lg rounded-3 border-0 shadow-sm"
               name="start_time" value="<?php echo e($program['start_time']); ?>" required>
      </div>

      <div class="col-md-4">
        <label class="form-label fw-semibold">
          <i class="fas fa-clock me-2 text-secondary"></i> Fim
        </label>
        <input type="time" class="form-control form-control-lg rounded-3 border-0 shadow-sm"
               name="end_time" value="<?php echo e($program['end_time']); ?>" required>
      </div>

      <div class="col-12 text-end mt-4">
        <button class="btn btn-brand px-4 py-2 rounded-pill fw-semibold shadow-sm me-2">
          <i class="fas fa-save me-2"></i> Salvar
        </button>
        <a href="/admin/programs.php" class="btn btn-outline-secondary px-4 py-2 rounded-pill shadow-sm">
          <i class="fas fa-times me-2"></i> Cancelar
        </a>
      </div>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
