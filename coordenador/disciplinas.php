<?php include('../includes/header.php'); ?>
<div class="d-flex">
  <?php include('../includes/sidebar_coordenador.php'); ?>
  <div class="flex-grow-1">
    <?php include('../includes/topbar.php'); ?>
    <div class="content">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold m-0">Disciplinas</h4>
        <a href="nova_disciplina.php" class="btn btn-primary">+ Nova Disciplina</a>
      </div>
      <?php $rows = $pdo->query("SELECT nome,codigo FROM disciplinas ORDER BY nome")->fetchAll(); ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle shadow-sm bg-white rounded-3">
          <thead class="table-primary"><tr><th>Disciplina</th><th>Código</th></tr></thead>
          <tbody>
            <?php foreach ($rows as $d): ?>
            <tr><td><?= htmlspecialchars($d['nome']) ?></td><td><?= htmlspecialchars($d['codigo']) ?></td></tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
</body></html>
