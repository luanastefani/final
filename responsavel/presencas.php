<?php include('../includes/header.php'); ?>
<?php
require_once __DIR__ . '/../config/config.php';
if (empty($_SESSION['usuario_id'])) { header("Location: ../login.php"); exit; }
$responsavelId = $_SESSION['responsavel_id'] ?? 0;

$sql = "
SELECT uu.nome AS aluno, d.nome AS disciplina,
       COUNT(e.id) AS total_aulas,
       SUM(CASE WHEN p.presente=1 THEN 1 ELSE 0 END) AS presencas
FROM responsaveis_alunos ra
JOIN alunos al ON al.id=ra.aluno_id
JOIN usuarios uu ON uu.id=al.usuario_id
JOIN matriculas m ON m.aluno_id=al.id
JOIN turmas t ON t.id=m.turma_id
JOIN disciplinas d ON d.id=t.disciplina_id
JOIN eventos e ON e.turma_id=t.id AND e.tipo='AULA'
LEFT JOIN presencas p ON p.evento_id=e.id AND p.aluno_id=al.id
WHERE ra.responsavel_id=?
GROUP BY uu.nome, d.nome
ORDER BY uu.nome, d.nome
";
$st = $pdo->prepare($sql);
$st->execute([$responsavelId]);
$rows = $st->fetchAll();
?>
<div class="d-flex">
  <?php include('../includes/sidebar_responsavel.php'); ?>
  <div class="flex-grow-1">
    <?php include('../includes/topbar.php'); ?>
    <div class="content">
      <h4 class="fw-bold mb-4">Presenças</h4>
      <div class="table-responsive">
        <table class="table table-hover align-middle shadow-sm bg-white rounded-3">
          <thead class="table-primary"><tr><th>Aluno</th><th>Disciplina</th><th>Total</th><th>Presenças</th><th>Faltas</th><th>Frequência</th></tr></thead>
          <tbody>
            <?php foreach ($rows as $r):
              $faltas = (int)$r['total_aulas'] - (int)$r['presencas'];
              $perc = (int)round(($r['presencas'] / max(1,$r['total_aulas'])) * 100);
            ?>
            <tr>
              <td><?= htmlspecialchars($r['aluno']) ?></td>
              <td><?= htmlspecialchars($r['disciplina']) ?></td>
              <td><?= (int)$r['total_aulas'] ?></td>
              <td><?= (int)$r['presencas'] ?></td>
              <td><?= $faltas ?></td>
              <td><?= $perc ?>%</td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
</body></html>
