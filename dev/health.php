<?php
require_once __DIR__ . '/../config/config.php';
$checks = [];
try { $q = $pdo->query("SELECT COUNT(*) AS c FROM usuarios"); $checks['usuarios'] = $q->fetch()['c']; } catch(Throwable $e){ $checks['usuarios']='erro'; }
$tables = ['papeis','usuarios_papeis','cursos','disciplinas','turmas','alunos','professores','responsaveis','responsaveis_alunos','matriculas','atividades','entregas','notas','materiais_estudo','comunicados','eventos','presencas'];
foreach ($tables as $t) {
  try { $c = $pdo->query("SELECT COUNT(*) c FROM {$t}")->fetch()['c']; $checks[$t]=$c; } catch(Throwable $e){ $checks[$t]='erro'; }
}
header('Content-Type: text/plain; charset=utf-8');
print_r($checks);
