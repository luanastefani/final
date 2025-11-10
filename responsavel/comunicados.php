<?php include('../includes/header.php'); ?>
<?php
require_once __DIR__ . '/../config/config.php';
if (empty($_SESSION['usuario_id'])) { header("Location: ../login.php"); exit; }
$responsavelId = $_SESSION['responsavel_id'] ?? 0;

$sql = "
SELECT DISTINCT c.titulo, c.conteudo, DATE_FORMAT(c.publicado_em,'%d/%m/%Y') AS data
FROM comunicados c
LEFT JOIN turmas t ON t.id=c.turma_id
LEFT JOIN disciplinas d ON d.id=t.disciplina_id
LEFT JOIN responsaveis_alunos ra ON 1=1
LEFT JOIN alunos al ON al.id=ra.aluno_id
LEFT JOIN matriculas m ON m.aluno_id=al.id AND (c.escopo='TURMA' AND c.turma_id=m.turma_id)
WHERE ra.responsavel_id = ? OR c.escopo='INSTITUICAO'
ORDER BY c.publicado_em DESC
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
      <h4 class="fw-bold mb-4">Comunicados</h4>
      <div class="row g-4">
        <?php foreach ($rows as $c): ?>
        <div class="col-md-6">
          <div class="card card-comunicado shadow-sm p-4 fade-in">
            <div class="d-flex justify-content-between">
              <h5 class="fw-bold m-0 text-primary"><?= htmlspecialchars($c['titulo']) ?></h5>
              <span class="text-secondary" style="font-size: 14px;"><?= htmlspecialchars($c['data']) ?></span>
            </div>
            <p class="mt-3 text-dark"><?= nl2br(htmlspecialchars($c['conteudo'])) ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
</body></html>
