<?php include('../includes/header.php'); ?>
<div class="d-flex">
  <?php include('../includes/sidebar_admin.php'); ?>
  <div class="flex-grow-1">
    <?php include('../includes/topbar.php'); ?>
    <div class="content" style="max-width: 700px;">
      <h4 class="fw-bold mb-4">Novo Usuário</h4>
      <?php
      $msg=null;
      if ($_SERVER['REQUEST_METHOD']==='POST') {
        $nome=trim($_POST['nome']??'');
        $email=trim($_POST['email']??'');
        $papel=trim($_POST['papel']??'');
        if ($nome && $email && $papel) {
          try {
            $pdo->prepare("INSERT INTO usuarios (nome,email) VALUES (?,?)")->execute([$nome,$email]);
            $uid = $pdo->lastInsertId();
            $pid = $pdo->prepare("SELECT id FROM papeis WHERE nome=?");
            $pid->execute([strtoupper($papel)]);
            $row=$pid->fetch();
            if ($row) {
              $pdo->prepare("INSERT INTO usuarios_papeis (usuario_id,papel_id) VALUES (?,?)")->execute([$uid,$row['id']]);
              if ($papel==='ALUNO') $pdo->prepare("INSERT INTO alunos (usuario_id) VALUES (?)")->execute([$uid]);
              if ($papel==='PROFESSOR') $pdo->prepare("INSERT INTO professores (usuario_id) VALUES (?)")->execute([$uid]);
              if ($papel==='RESPONSAVEL') $pdo->prepare("INSERT INTO responsaveis (usuario_id) VALUES (?)")->execute([$uid]);
            }
            $msg=['success','Usuário criado!'];
          } catch(Throwable $e){ $msg=['danger','Erro: '.$e->getMessage()]; }
        } else { $msg=['danger','Preencha todos os campos.']; }
      }
      if ($msg) echo "<div class='alert alert-{$msg[0]}'>{$msg[1]}</div>";
      ?>
      <form method="POST" class="shadow-sm bg-white p-4 rounded-3">
        <div class="mb-3"><label class="form-label fw-semibold">Nome</label><input type="text" name="nome" class="form-control" required></div>
        <div class="mb-3"><label class="form-label fw-semibold">Email</label><input type="email" name="email" class="form-control" required></div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Papel</label>
          <select name="papel" class="form-select" required>
            <option>ALUNO</option><option>PROFESSOR</option><option>COORDENADOR</option><option>RESPONSAVEL</option><option>ADMIN</option>
          </select>
        </div>
        <div class="d-flex justify-content-end"><a href="usuarios.php" class="btn btn-secondary me-2">Cancelar</a><button class="btn btn-primary">Salvar</button></div>
      </form>
    </div>
  </div>
</div>
</body></html>
