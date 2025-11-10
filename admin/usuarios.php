<?php include('../includes/header.php'); ?>
<div class="d-flex">
  <?php include('../includes/sidebar_admin.php'); ?>
  <div class="flex-grow-1">
    <?php include('../includes/topbar.php'); ?>
    <div class="content">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold m-0">Usuários</h4>
        <a href="novo_usuario.php" class="btn btn-primary">+ Novo Usuário</a>
      </div>
      <?php
      $rows = $pdo->query("SELECT id,nome,email,ativo,bloqueado FROM usuarios ORDER BY nome")->fetchAll();
      ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle shadow-sm bg-white rounded-3">
          <thead class="table-primary"><tr><th>Nome</th><th>Email</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($rows as $u): ?>
            <tr>
              <td><?= htmlspecialchars($u['nome']) ?></td>
              <td><?= htmlspecialchars($u['email']) ?></td>
              <td><?= $u['ativo'] ? 'Ativo' : 'Inativo' ?><?= $u['bloqueado'] ? ' / Bloqueado' : '' ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
</body></html>
