<?php include('../includes/header.php'); ?>
<?php
require_once __DIR__ . '/../config/config.php';
if (empty($_SESSION['usuario_id'])) { header("Location: ../login.php"); exit; }
$alunoId = $_SESSION['aluno_id'] ?? 0;

$sql = "
SELECT d.nome AS disciplina, a.titulo AS atividade,
       DATE_FORMAT(a.entrega_em,'%d/%m/%Y %H:%i') AS prazo,
       CASE
         WHEN e.id IS NULL AND a.entrega_em < NOW() THEN 'atrasada'
         WHEN e.id IS NULL THEN 'pendente'
         ELSE 'entregue'
       END AS status,
       a.id AS atividade_id
FROM atividades a
JOIN turmas t ON t.id=a.turma_id
JOIN disciplinas d ON d.id=t.disciplina_id
JOIN matriculas m ON m.turma_id=t.id AND m.aluno_id=?
LEFT JOIN entregas e ON e.atividade_id=a.id AND e.aluno_id=m.aluno_id
ORDER BY a.entrega_em ASC";
$st = $pdo->prepare($sql);
$st->execute([$alunoId]);
$rows = $st->fetchAll();
?>
<div class="d-flex">
  <?php include('../includes/sidebar_aluno.php'); ?>
  <div class="flex-grow-1">
    <?php include('../includes/topbar.php'); ?>
    <div class="content">
      <h4 class="fw-bold mb-4">Tarefas</h4>
      <div class="table-responsive">
        <table class="table table-hover align-middle shadow-sm bg-white rounded-3">
          <thead class="table-primary">
            <tr><th>Disciplina</th><th>Atividade</th><th>Prazo</th><th>Status</th><th>Enviar</th></tr>
          </thead>
          <tbody>
            <?php foreach ($rows as $t): ?>
            <tr>
              <td><?= htmlspecialchars($t['disciplina']) ?></td>
              <td><?= htmlspecialchars($t['atividade']) ?></td>
              <td><?= $t['prazo'] ?></td>
              <td><?php
                if ($t['status']==='entregue') echo "<span class='text-success fw-bold'>Entregue</span>";
                elseif ($t['status']==='pendente') echo "<span class='text-warning fw-bold'>Pendente</span>";
                else echo "<span class='text-danger fw-bold'>Atrasada</span>";
              ?></td>
              <td><a href="enviar_tarefa.php?atividade_id=<?= $t['atividade_id'] ?>" class="btn btn-primary btn-sm">Enviar</a></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
</body></html>
