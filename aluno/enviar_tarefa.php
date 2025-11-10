<?php include('../includes/header.php'); ?>
<?php
require_once __DIR__ . '/../config/config.php';
if (empty($_SESSION['usuario_id'])) { header("Location: ../login.php"); exit; }
$alunoId = $_SESSION['aluno_id'] ?? null;
if (!$alunoId) { die("Seu usuário não está vinculado a um aluno."); }

$atividadeId = (int)($_GET['atividade_id'] ?? 0);
$stm = $pdo->prepare("SELECT id, titulo, entrega_em FROM atividades WHERE id=?");
$stm->execute([$atividadeId]);
$atividade = $stm->fetch();
if (!$atividade) { http_response_code(404); die('Atividade não encontrada'); }

$prazo = new DateTime($atividade['entrega_em']);
$agora = new DateTime();
$bloqueado = $agora > $prazo;

$msg = null;
if ($_SERVER['REQUEST_METHOD']==='POST' && !$bloqueado) {
  if (!isset($_FILES['arquivo']) || $_FILES['arquivo']['error'] !== UPLOAD_ERR_OK) {
    $msg = ['type'=>'danger','text'=>'Falha no upload.'];
  } else {
    $dir = __DIR__ . '/../uploads/entregas';
    if (!is_dir($dir)) { mkdir($dir, 0775, true); }

    $nomeOriginal = basename($_FILES['arquivo']['name']);
    $nomeFinal = $atividadeId.'_'.$alunoId.'_'.time().'_'.preg_replace('/[^a-zA-Z0-9\._-]/','_', $nomeOriginal);
    $destino = $dir . '/' . $nomeFinal;

    if (move_uploaded_file($_FILES['arquivo']['tmp_name'], $destino)) {
      $status = ($agora <= $prazo) ? 'ENVIADA' : 'ATRASADA';
      $urlRelativa = 'uploads/entregas/'.$nomeFinal;

      $sql = "INSERT INTO entregas (atividade_id, aluno_id, arquivo_url, status)
              VALUES (?,?,?,?)
              ON DUPLICATE KEY UPDATE arquivo_url=VALUES(arquivo_url), status=VALUES(status), enviado_em=NOW()";
      $pdo->prepare($sql)->execute([$atividadeId, $alunoId, $urlRelativa, $status]);

      $msg = ['type'=>'success','text'=>'✅ Arquivo enviado com sucesso!'];
    } else {
      $msg = ['type'=>'danger','text'=>'Erro ao salvar arquivo no servidor.'];
    }
  }
}
?>
<div class="d-flex">
  <?php include('../includes/sidebar_aluno.php'); ?>
  <div class="flex-grow-1">
    <?php include('../includes/topbar.php'); ?>
    <div class="content">
      <h4 class="fw-bold mb-3">Enviar Tarefa</h4>
      <p class="text-secondary mb-4">Atividade: <strong><?= htmlspecialchars($atividade['titulo']) ?></strong></p>

      <?php if ($msg): ?>
        <div class="alert alert-<?= $msg['type'] ?>"><?= $msg['text'] ?></div>
      <?php endif; ?>

      <?php if ($bloqueado): ?>
        <div class="alert alert-danger">⛔ Prazo encerrado (<?= $prazo->format('d/m/Y H:i') ?>).</div>
      <?php else: ?>
        <form action="" method="POST" enctype="multipart/form-data" class="p-4 shadow-sm bg-white rounded-3" style="max-width:500px;">
          <label class="form-label fw-semibold">Selecione o arquivo (PDF/DOCX/ZIP até 10MB):</label>
          <input type="file" name="arquivo" class="form-control mb-3" required>
          <button type="submit" class="btn btn-primary w-100">Enviar</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</div>
</body></html>
