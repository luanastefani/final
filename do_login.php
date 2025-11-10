<?php
require_once __DIR__ . '/config/config.php';

$email  = trim($_POST['usuario'] ?? '');
$perfil = strtoupper(trim($_POST['perfil'] ?? 'ALUNO'));

$u = $pdo->prepare("SELECT id, nome, email, bloqueado FROM usuarios WHERE email=? LIMIT 1");
$u->execute([$email]);
$user = $u->fetch();

if (!$user) { die("Usuário não encontrado no banco. Use um e-mail do seed (ex.: aluno@sigaa.local)."); }
if ((int)$user['bloqueado'] === 1) { die("Usuário bloqueado."); }

$_SESSION['usuario_id'] = (int)$user['id'];
$_SESSION['nome']       = $user['nome'];
$_SESSION['papel']      = $perfil;

// map aluno_id se for aluno
if ($perfil === 'ALUNO') {
  $al = $pdo->prepare("SELECT id FROM alunos WHERE usuario_id=?");
  $al->execute([$_SESSION['usuario_id']]);
  $a = $al->fetch();
  if ($a) $_SESSION['aluno_id'] = (int)$a['id'];
}

// map responsavel_id se for responsável
if ($perfil === 'RESPONSAVEL') {
  $rs = $pdo->prepare("SELECT id FROM responsaveis WHERE usuario_id=?");
  $rs->execute([$_SESSION['usuario_id']]);
  $r = $rs->fetch();
  if ($r) $_SESSION['responsavel_id'] = (int)$r['id'];
}

switch ($perfil) {
  case 'ALUNO': header("Location: aluno/dashboard.php"); break;
  case 'COORDENADOR': header("Location: coordenador/dashboard.php"); break;
  case 'ADMIN': header("Location: admin/dashboard.php"); break;
  case 'RESPONSAVEL': header("Location: responsavel/dashboard.php"); break;
  default: header("Location: login.php"); break;
}
