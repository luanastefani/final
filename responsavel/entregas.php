<?php include('../includes/header.php'); ?>
<?php
require_once __DIR__ . '/../config/config.php';
if (empty($_SESSION['usuario_id'])) { header("Location: ../login.php"); exit; }
$responsavelId = $_SESSION['responsavel_id'] ?? 0;

$sql = "
SELECT uu.nome AS aluno, d.nome AS disciplina, a.titulo AS atividade,
       CASE
         WHEN e.id IS NULL AND a.entrega_em < NOW() THEN 'Não entregue (atrasada)'
         WHEN e.id IS NULL THEN 'Pendente'
         ELSE e.status
       END AS status
FROM responsaveis_alunos ra
JOIN alunos al ON al.id=ra.aluno_id
JOIN usuarios uu ON uu.id=al.usuario_id
JOIN matriculas m ON m.aluno_id=al.id
JOIN turmas t ON t.id=m.turma_id
JOIN disciplinas d ON d.id=t.disciplina_id
JOIN atividades a ON a.turma_id=t.id
LEFT JOIN entregas e ON e.atividade_id=a.id AND e.aluno_id=al.id
WHERE ra.responsavel_id=?
ORDER BY uu.nome, d.nome, a.entrega_em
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
      <h4 class="fw-bold mb-4">Entregas</h4>
      <div class="table-responsive">
        <table class="table table-hover align-middle shadow-sm bg-white rounded-3">
          <thead class="table-primary"><tr><th>Aluno</th><th>Disciplina</th><th>Atividade</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($rows as $r): ?>
            <tr>
              <td><?= htmlspecialchars($r['aluno']) ?></td>
              <td><?= htmlspecialchars($r['disciplina']) ?></td>
              <td><?= htmlspecialchars($r['atividade']) ?></td>
              <td><?= htmlspecialchars($r['status']) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
</body></html>
