<?php include('../includes/header.php'); ?>
<?php
if (empty($_SESSION['usuario_id'])) { header("Location: ../login.php"); exit; }
$turmaId = (int)($_GET['turma_id'] ?? 0);
$head = $pdo->prepare("
  SELECT d.nome AS disciplina, t.codigo AS turma, u.nome AS professor
  FROM turmas t
  JOIN disciplinas d ON d.id=t.disciplina_id
  LEFT JOIN turmas_professores tp ON tp.turma_id=t.id AND tp.papel_na_turma='PRINCIPAL'
  LEFT JOIN professores p ON p.id=tp.professor_id
  LEFT JOIN usuarios u ON u.id=p.usuario_id
  WHERE t.id=?");
$head->execute([$turmaId]);
$disc = $head->fetch();
$ativ = $pdo->prepare("
  SELECT id, titulo, descricao, entrega_em, DATE_FORMAT(entrega_em,'%d/%m/%Y %H:%i') AS prazo_fmt
  FROM atividades WHERE turma_id=? ORDER BY entrega_em ASC");
$ativ->execute([$turmaId]);
$atividades = $ativ->fetchAll();
?>
<div class="d-flex">
  <?php include('../includes/sidebar_aluno.php'); ?>
  <div class="flex-grow-1">
    <?php include('../includes/topbar.php'); ?>
    <div class="content">
      <h4 class="fw-bold mb-1"><?= htmlspecialchars($disc['disciplina'] ?? 'Disciplina') ?></h4>
      <p class="text-secondary mb-4">Professor(a): <?= htmlspecialchars($disc['professor'] ?? '—') ?> • Turma: <?= htmlspecialchars($disc['turma'] ?? '') ?></p>
      <h5 class="fw-bold mb-3">Atividades</h5>
      <div class="table-responsive">
        <table class="table table-hover align-middle shadow-sm bg-white rounded-3">
          <thead class="table-primary">
            <tr><th>Atividade</th><th>Descrição</th><th>Prazo</th><th>Enviar</th></tr>
          </thead>
          <tbody>
            <?php foreach ($atividades as $a): ?>
            <tr>
              <td><?= htmlspecialchars($a['titulo']) ?></td>
              <td><?= htmlspecialchars($a['descricao']) ?></td>
              <td><?= $a['prazo_fmt'] ?></td>
              <td><a href="enviar_tarefa.php?atividade_id=<?= $a['id'] ?>" class="btn btn-primary btn-sm">Enviar Arquivo</a></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
</body></html>
