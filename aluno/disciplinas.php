<?php include('../includes/header.php'); ?>
<?php
if (empty($_SESSION['usuario_id'])) { header("Location: ../login.php"); exit; }
$alunoId = $_SESSION['aluno_id'] ?? null;
if (!$alunoId) { die("Faça login como aluno."); }

$sql = "
SELECT d.id AS disciplina_id, d.nome AS disciplina, t.id AS turma_id, t.codigo AS turma_codigo,
       u.nome AS professor
FROM matriculas m
JOIN turmas t           ON t.id = m.turma_id
JOIN disciplinas d      ON d.id = t.disciplina_id
LEFT JOIN turmas_professores tp ON tp.turma_id = t.id AND tp.papel_na_turma='PRINCIPAL'
LEFT JOIN professores p  ON p.id = tp.professor_id
LEFT JOIN usuarios u     ON u.id = p.usuario_id
WHERE m.aluno_id = ?
ORDER BY d.nome
";
$stmt = $pdo->prepare($sql);
$stmt->execute([$alunoId]);
$disciplinas = $stmt->fetchAll();
?>
<div class="d-flex">
  <?php include('../includes/sidebar_aluno.php'); ?>
  <div class="flex-grow-1">
    <?php include('../includes/topbar.php'); ?>
    <div class="content">
      <h4 class="fw-bold mb-4">Disciplinas</h4>
      <div class="row g-4">
        <?php foreach ($disciplinas as $d): ?>
          <div class="col-md-4">
            <div class="card card-disciplina p-4 shadow-sm">
              <h5 class="fw-bold text-primary"><?= htmlspecialchars($d['disciplina']) ?></h5>
              <p class="text-secondary mb-2">Professor(a): <?= htmlspecialchars($d['professor'] ?? '—') ?> • Turma: <?= htmlspecialchars($d['turma_codigo']) ?></p>
              <div class="d-flex gap-2">
                <a class="btn btn-sm btn-outline-primary" href="atividades_disciplina.php?turma_id=<?= $d['turma_id'] ?>">Atividades</a>
                <a class="btn btn-sm btn-outline-secondary" href="materiais_disciplina.php?turma_id=<?= $d['turma_id'] ?>">Materiais</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
</body></html>
