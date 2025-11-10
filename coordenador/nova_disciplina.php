<?php include('../includes/header.php'); ?>
<div class="d-flex">
  <?php include('../includes/sidebar_coordenador.php'); ?>
  <div class="flex-grow-1">
    <?php include('../includes/topbar.php'); ?>
    <div class="content" style="max-width: 700px;">
      <h4 class="fw-bold mb-4">Cadastrar Nova Disciplina</h4>
      <?php
      $ok = null;
      if ($_SERVER['REQUEST_METHOD']==='POST') {
        $nome = trim($_POST['nome'] ?? '');
        $codigo = trim($_POST['codigo'] ?? '');
        if ($nome && $codigo) {
          $st = $pdo->prepare("INSERT INTO disciplinas (nome,codigo) VALUES (?,?)");
          try { $st->execute([$nome,$codigo]); $ok = ['success','Disciplina cadastrada!']; }
          catch(Throwable $e){ $ok = ['danger','Erro: '.$e->getMessage()]; }
        } else { $ok = ['danger','Preencha todos os campos.']; }
      }
      if ($ok) echo "<div class='alert alert-{$ok[0]}'>{$ok[1]}</div>";
      ?>
      <form method="POST" class="shadow-sm bg-white p-4 rounded-3">
        <div class="mb-3"><label class="form-label fw-semibold">Nome</label><input type="text" name="nome" class="form-control" required></div>
        <div class="mb-3"><label class="form-label fw-semibold">Código</label><input type="text" name="codigo" class="form-control" required></div>
        <div class="d-flex justify-content-end"><a href="disciplinas.php" class="btn btn-secondary me-2">Cancelar</a><button class="btn btn-primary">Cadastrar</button></div>
      </form>
    </div>
  </div>
</div>
</body></html>
