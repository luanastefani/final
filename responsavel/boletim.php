<?php include('../includes/header.php'); ?>
<?php
require_once __DIR__ . '/../config/config.php';
if (empty($_SESSION['usuario_id'])) { header("Location: ../login.php"); exit; }
$responsavelId = $_SESSION['responsavel_id'] ?? 0;

$sql = "
SELECT u.nome AS aluno, d.nome AS disciplina, a.titulo AS atividade, n.nota, DATE_FORMAT(n.atualizado_em,'%d/%m/%Y') AS data
FROM responsaveis_alunos ra
JOIN alunos al ON al.id=ra.aluno_id
JOIN usuarios u ON u.id=al.usuario_id
LEFT JOIN entregas e ON e.aluno_id=al.id
LEFT JOIN atividades a ON a.id=e.atividade_id
LEFT JOIN turmas t ON t.id=a.turma_id
LEFT JOIN disciplinas d ON d.id=t.disciplina_id
LEFT JOIN notas n ON n.entrega_id=e.id AND n.liberada=1
WHERE ra.responsavel_id=?
ORDER BY u.nome, d.nome, a.titulo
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
      <h4 class="fw-bold mb-4">Boletim</h4>
      <div class="table-responsive">
        <table class="table table-hover align-middle shadow-sm bg-white rounded-3">
          <thead class="table-primary"><tr><th>Aluno</th><th>Disciplina</th><th>Atividade</th><th>Nota</th><th>Atualizado</th></tr></thead>
          <tbody>
            <?php foreach ($rows as $r): ?>
            <tr>
              <td><?= htmlspecialchars($r['aluno']) ?></td>
              <td><?= htmlspecialchars($r['disciplina'] ?? '') ?></td>
              <td><?= htmlspecialchars($r['atividade'] ?? '') ?></td>
              <td><?= $r['nota'] !== null ? number_format($r['nota'],1,',','.') : '—' ?></td>
              <td><?= htmlspecialchars($r['data'] ?? '') ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
</body></html>
