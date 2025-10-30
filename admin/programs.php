<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

// Buscar todos os programas
$stmt = $pdo->query("SELECT id, title, description, start_time, end_time, day_of_week, presenter FROM programs ORDER BY id DESC");
$programs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
    <h1 class="fw-bold mb-2">Programas</h1>
    <a href="/radio/admin/program_new.php" class="btn btn-primary rounded-pill shadow-sm mb-2">+ Novo Programa</a>
  </div>

  <div class="table-responsive shadow-lg rounded-4">
    <table class="table table-striped table-hover align-middle mb-0">
      <thead class="table-dark">
        <tr>
          <th scope="col">#</th>
          <th scope="col">Título</th>
          <th scope="col">Descrição</th>
          <th scope="col">Dia</th>
          <th scope="col">Horário</th>
          <th scope="col">Apresentador</th>
          <th scope="col" class="text-center">Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($programs): ?>
          <?php foreach ($programs as $prog): ?>
            <tr>
              <td><?php echo e($prog['id']); ?></td>
              <td><?php echo e($prog['title']); ?></td>
              <td><?php echo e(mb_strimwidth($prog['description'], 0, 50, '...')); ?></td>
              <td><?php echo e($prog['day_of_week']); ?></td>
              <td><?php echo date('H:i', strtotime($prog['start_time'])); ?> - <?php echo date('H:i', strtotime($prog['end_time'])); ?></td>
              <td><?php echo e($prog['presenter']); ?></td>
              <td class="text-center">
                <a href="/radio/admin/program_edit.php?id=<?php echo $prog['id']; ?>" 
                   class="btn btn-sm btn-outline-primary rounded-pill">Editar</a>
                <a href="/radio/admin/program_delete.php?id=<?php echo $prog['id']; ?>" 
                   class="btn btn-sm btn-outline-danger rounded-pill" 
                   onclick="return confirm('Apagar este programa?');">Apagar</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="7" class="text-center text-muted">Nenhum programa encontrado.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<style>
.table-responsive {
  overflow-x: auto;
}
.table-hover tbody tr:hover {
  background-color: rgba(0, 123, 255, 0.05);
}
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
