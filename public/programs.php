<?php
// programs.php
require_once __DIR__ . '/../includes/header.php';

$page    = max(1, intval($_GET['page'] ?? 1));
$perPage = 10;
$offset  = ($page - 1) * $perPage;

// Total de registros
$total = (int)$pdo->query("SELECT COUNT(*) FROM programs")->fetchColumn();

// Buscar programas (ordenar por dia da semana e hora de início)
$sql = "
  SELECT id, title, description, presenter, day_of_week, start_time, end_time
  FROM programs
  ORDER BY FIELD(day_of_week,'Segunda','Terça','Quarta','Quinta','Sexta','Sábado','Domingo'),
           start_time
  LIMIT :limit OFFSET :offset
";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$programs = $stmt->fetchAll();

$totalPages = max(1, (int)ceil($total / $perPage));
?>
<div class="container my-5">
  <!-- Cabeçalho -->
  <div class="text-center mb-5">
    <h1 class="fw-bold text-brand"><i class="fa-solid fa-tv"></i> Programas</h1>
    <p class="text-muted">Confira a nossa grade semanal de programação.</p>
  </div>

  <?php if (!$programs): ?>
    <div class="text-center text-muted py-5">
      <p class="mb-2">Ainda não há programas cadastrados.</p>
    </div>
  <?php else: ?>
    <div class="table-responsive rounded-4 shadow-sm">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th class="text-nowrap">Dia</th>
            <th class="text-nowrap">Início</th>
            <th class="text-nowrap">Fim</th>
            <th class="text-nowrap">Programa</th>
            <th class="text-nowrap">Apresentador</th>
            <th>Descrição</th>
            <th class="text-center text-nowrap">Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($programs as $g): ?>
            <tr>
              <td>
                <span class="badge bg-primary-subtle text-primary border rounded-pill px-3 py-2">
                  <?php echo e($g['day_of_week']); ?>
                </span>
              </td>
              <td class="fw-semibold"><?php echo date('H:i', strtotime($g['start_time'])); ?></td>
              <td class="fw-semibold"><?php echo date('H:i', strtotime($g['end_time'])); ?></td>
              <td class="fw-bold"><?php echo e($g['title']); ?></td>
              <td><?php echo e($g['presenter'] ?? ''); ?></td>
              <td class="text-muted small"><?php echo e($g['description'] ?? ''); ?></td>
              <td class="text-center">
                <a href="program_edit.php?id=<?php echo $g['id']; ?>" 
                   class="btn btn-sm btn-outline-primary rounded-pill me-1">
                   <i class="fa-solid fa-pen-to-square"></i> Editar
                </a>
                <a href="program_delete.php?id=<?php echo $g['id']; ?>" 
                   class="btn btn-sm btn-outline-danger rounded-pill"
                   onclick="return confirm('Tem certeza que deseja excluir este programa?');">
                   <i class="fa-solid fa-trash"></i> Excluir
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Paginação -->
    <nav class="mt-5">
      <ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
            <a class="page-link rounded-pill mx-1 shadow-sm" href="programs.php?page=<?php echo $i; ?>">
              <?php echo $i; ?>
            </a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
