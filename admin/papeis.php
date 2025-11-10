<?php include('../includes/header.php'); ?>
<div class="d-flex">
  <?php include('../includes/sidebar_admin.php'); ?>
  <div class="flex-grow-1">
    <?php include('../includes/topbar.php'); ?>
    <div class="content">
      <h4 class="fw-bold mb-4">Papéis</h4>
      <?php $rows=$pdo->query("SELECT * FROM papeis ORDER BY nome")->fetchAll(); ?>
      <ul class="list-group">
        <?php foreach ($rows as $p): ?>
        <li class="list-group-item d-flex justify-content-between"><span><?= $p['id'] ?> - <?= htmlspecialchars($p['nome']) ?></span></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</div>
</body></html>
