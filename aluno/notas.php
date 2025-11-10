<?php include('../includes/header.php'); ?>
<?php
require_once __DIR__ . '/../config/config.php';
if (empty($_SESSION['usuario_id'])) { header("Location: ../login.php"); exit; }
$alunoId = $_SESSION['aluno_id'] ?? 0;

$sql = "
SELECT d.nome AS disciplina, a.titulo AS atividade, n.nota, DATE_FORMAT(n.atualizado_em,'%d/%m/%Y %H:%i') AS quando
FROM entregas e
JOIN atividades a ON a.id=e.atividade_id
JOIN turmas t ON t.id=a.turma_id
JOIN disciplinas d ON d.id=t.disciplina_id
JOIN notas n ON n.entrega_id=e.id AND n.liberada=1
WHERE e.aluno_id=?
ORDER BY d.nome, a.titulo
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
      <h4 class="fw-bold mb-4">Notas</h4>
      <div class="table-responsive">
        <table class="table table-hover align-middle shadow-sm bg-white rounded-3">
          <thead class="table-primary"><tr><th>Disciplina</th><th>Atividade</th><th>Nota</th><th>Atualizado</th></tr></thead>
          <tbody>
            <?php foreach ($rows as $n): ?>
              <tr>
                <td><?= htmlspecialchars($n['disciplina']) ?></td>
                <td><?= htmlspecialchars($n['atividade']) ?></td>
                <td><?= number_format($n['nota'], 1, ',', '.') ?></td>
                <td><?= $n['quando'] ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
</body></html>
