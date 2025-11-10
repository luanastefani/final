<?php include('../includes/header.php'); ?>
<?php
if (empty($_SESSION['usuario_id'])) { header("Location: ../login.php"); exit; }
$turmaId = (int)($_GET['turma_id'] ?? 0);
$head = $pdo->prepare("
  SELECT d.nome AS disciplina, t.codigo AS turma
  FROM turmas t JOIN disciplinas d ON d.id=t.disciplina_id WHERE t.id=?");
$head->execute([$turmaId]);
$det = $head->fetch();
$nomeDisciplina = $det ? ($det['disciplina']." — Turma ".$det['turma']) : 'Disciplina';
$stm = $pdo->prepare("
  SELECT id, titulo, arquivo_url, DATE_FORMAT(publicado_em, '%d/%m/%Y') AS data
  FROM materiais_estudo WHERE turma_id=? ORDER BY publicado_em DESC");
$stm->execute([$turmaId]);
$materiais = $stm->fetchAll();
?>
<div class="d-flex">
  <?php include('../includes/sidebar_aluno.php'); ?>
  <div class="flex-grow-1">
    <?php include('../includes/topbar.php'); ?>
    <div class="content">
      <h4 class="fw-bold mb-3">Materiais - <?= htmlspecialchars($nomeDisciplina) ?></h4>
      <div class="table-responsive">
        <table class="table table-hover align-middle shadow-sm bg-white rounded-3">
          <thead class="table-primary">
            <tr><th>Título</th><th>Data</th><th>Download</th></tr>
          </thead>
          <tbody>
            <?php foreach ($materiais as $m): ?>
            <tr>
              <td><?= htmlspecialchars($m['titulo']) ?></td>
              <td><?= $m['data'] ?></td>
              <td>
                <?php if (!empty($m['arquivo_url'])): ?>
                  <a href="<?= htmlspecialchars($m['arquivo_url']) ?>" class="btn btn-primary btn-sm" download>Baixar</a>
                <?php else: ?><span class="text-muted">—</span><?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
</body></html>
