<?php include('../includes/header.php'); ?>
<?php
require_once __DIR__ . '/../config/config.php';
if (empty($_SESSION['usuario_id'])) { header("Location: ../login.php"); exit; }
$alunoId = $_SESSION['aluno_id'] ?? 0;

$sql = "
SELECT d.nome AS disciplina,
       COUNT(e.id) AS total_eventos,
       SUM(CASE WHEN p.presente=1 THEN 1 ELSE 0 END) AS presencas
FROM matriculas m
JOIN turmas t ON t.id=m.turma_id
JOIN disciplinas d ON d.id=t.disciplina_id
JOIN eventos e ON e.turma_id=t.id AND e.tipo='AULA'
LEFT JOIN presencas p ON p.evento_id=e.id AND p.aluno_id=m.aluno_id
WHERE m.aluno_id=?
GROUP BY d.nome
ORDER BY d.nome
";
$st = $pdo->prepare($sql);
$st->execute([$alunoId]);
$rows = $st->fetchAll();
?>
<div class="d-flex">
  <?php include('../includes/sidebar_aluno.php'); ?>
  <div class="flex-grow-1">
    <?php include('../includes/topbar.php'); ?>
    <div class="content">
      <h4 class="fw-bold mb-4">Frequência</h4>
      <div class="table-responsive">
        <table class="table table-hover align-middle shadow-sm bg-white rounded-3">
          <thead class="table-primary"><tr><th>Disciplina</th><th>Total Aulas</th><th>Presenças</th><th>Faltas</th><th>Frequência</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($rows as $r):
              $faltas = (int)$r['total_eventos'] - (int)$r['presencas'];
              $perc = (int)round(($r['presencas'] / max(1,$r['total_eventos'])) * 100);
              $status = $perc >= 75 ? "<span class='text-success fw-bold'>Aprovado</span>" : "<span class='text-danger fw-bold'>Reprovado por Falta</span>";
            ?>
              <tr>
                <td><?= htmlspecialchars($r['disciplina']) ?></td>
                <td><?= (int)$r['total_eventos'] ?></td>
                <td><?= (int)$r['presencas'] ?></td>
                <td><?= $faltas ?></td>
                <td><?= $perc ?>%</td>
                <td><?= $status ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
</body></html>
