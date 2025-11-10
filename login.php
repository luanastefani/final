<?php
require_once __DIR__ . '/config/config.php';
$tipo = isset($_GET['tipo']) ? ucfirst($_GET['tipo']) : "Aluno";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - <?= htmlspecialchars($tipo) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <link rel="shortcut icon" href="img/favicon.png" type="image/x-icon">
</head>
<body class="index-page">
  <div class="d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="p-4 rounded" style="background: rgba(255,255,255,0.9); width: 380px; backdrop-filter: blur(6px); box-shadow: 0 8px 20px rgba(0,0,0,0.25);">
      <h3 class="text-center mb-4">Login - <?= htmlspecialchars($tipo) ?></h3>
      <form action="do_login.php" method="post">
        <input type="hidden" name="perfil" value="<?= htmlspecialchars($tipo) ?>">
        <div class="mb-3">
          <label class="form-label">E-mail</label>
          <input type="email" class="form-control" name="usuario" required placeholder="seuemail@sigaa.local">
        </div>
        <div class="mb-3">
          <label class="form-label">Senha</label>
          <input type="password" class="form-control" name="senha" required placeholder="(use vazio no MVP)">
        </div>
        <button type="submit" class="btn btn-primary w-100">Entrar</button>
      </form>
      <div class="mt-3 text-center">
        <small>Perfis: <a href="login.php?tipo=Aluno">Aluno</a> • <a href="login.php?tipo=Coordenador">Coordenador</a> • <a href="login.php?tipo=Admin">Admin</a> • <a href="login.php?tipo=Responsavel">Responsável</a></small>
      </div>
    </div>
  </div>
</body>
</html>
