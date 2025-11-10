<?php $nome = $_SESSION['nome'] ?? "Usuário"; ?>
<div class="header">
  <h4 class="m-0">Bem-vindo(a), <?= htmlspecialchars($nome) ?> 👋</h4>
  <a href="../logout.php" class="btn btn-light btn-sm">Sair</a>
</div>
