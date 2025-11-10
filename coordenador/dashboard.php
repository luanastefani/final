<?php include('../includes/header.php'); ?>
<div class="d-flex">
  <?php include('../includes/sidebar_coordenador.php'); ?>
  <div class="flex-grow-1">
    <?php include('../includes/topbar.php'); ?>
    <div class="content">
      <h4 class="fw-bold mb-4">Visão Geral</h4>
      <div class="row g-4">
        <?php
        $cards = [
          'Alunos' => "SELECT COUNT(*) c FROM alunos",
          'Professores' => "SELECT COUNT(*) c FROM professores",
          'Disciplinas' => "SELECT COUNT(*) c FROM disciplinas",
          'Turmas' => "SELECT COUNT(*) c FROM turmas",
        ];
        foreach ($cards as $label=>$sql) {
          $c = $pdo->query($sql)->fetch()['c'] ?? 0;
          echo '<div class="col-md-3"><div class="card p-4 shadow-sm text-center"><h6 class="fw-bold">'.$label.'</h6><p class="text-secondary mb-0">'.$c.'</p></div></div>';
        }
        ?>
      </div>
    </div>
  </div>
</div>
</body></html>
