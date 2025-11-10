<?php include('../includes/header.php'); ?>
<?php
require_once __DIR__ . '/../config/config.php';
if (empty($_SESSION['usuario_id'])) { header("Location: ../login.php"); exit; }

$alunoId = $_SESSION['aluno_id'] ?? null;
$turmasIds = [];
if ($alunoId) {
  $ts = $pdo->prepare("SELECT turma_id FROM matriculas WHERE aluno_id=?");
  $ts->execute([$alunoId]);
  $turmasIds = array_column($ts->fetchAll(), 'turma_id');
}

$params = [];
$where = "escopo='INSTITUICAO'";
if (!empty($turmasIds)) {
  $in = implode(',', array_fill(0, count($turmasIds), '?'));
  $where = "(escopo='INSTITUICAO' OR (escopo='TURMA' AND turma_id IN ($in)))";
  $params = $turmasIds;
}

$sql = "SELECT titulo AS titulo, conteudo AS mensagem, DATE_FORMAT(publicado_em,'%d/%m/%Y') AS data
        FROM comunicados
        WHERE $where
        ORDER BY publicado_em DESC";
$st = $pdo->prepare($sql);
$st->execute($params);
$comunicados = $st->fetchAll();
?>
<div class="d-flex">
  <?php include('../includes/sidebar_aluno.php'); ?>
  <div class="flex-grow-1">
    <?php include('../includes/topbar.php'); ?>
    <div class="content">
      <h4 class="fw-bold mb-4">Comunicados</h4>
      <div class="row g-4">
        <?php foreach ($comunicados as $c): ?>
        <div class="col-md-6">
          <div class="card card-comunicado shadow-sm p-4 fade-in">
            <div class="d-flex justify-content-between">
              <h5 class="fw-bold m-0 text-primary"><?= htmlspecialchars($c['titulo']) ?></h5>
              <span class="text-secondary" style="font-size: 14px;"><?= htmlspecialchars($c['data']) ?></span>
            </div>
            <p class="mt-3 text-dark"><?= nl2br(htmlspecialchars($c['mensagem'])) ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
</body></html>
