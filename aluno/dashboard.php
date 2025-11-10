<?php include('../includes/header.php'); ?>
<div class="d-flex">
  <?php include('../includes/sidebar_aluno.php'); ?>
  <div class="flex-grow-1">
    <?php include('../includes/topbar.php'); ?>
    <div class="content">
      <h5 class="fw-bold mb-3">Resumo</h5>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card p-4 shadow-sm">
            <h6 class="fw-bold">Entregas Pendentes</h6>
            <?php
              $alunoId = $_SESSION['aluno_id'] ?? 0;
              $q = $pdo->prepare("
                SELECT COUNT(*) c
                FROM atividades a
                JOIN matriculas m ON m.turma_id=a.turma_id AND m.aluno_id=?
                LEFT JOIN entregas e ON e.atividade_id=a.id AND e.aluno_id=m.aluno_id
                WHERE e.id IS NULL AND a.entrega_em >= NOW()
              ");
              $q->execute([$alunoId]);
              $pend = $q->fetch()['c'] ?? 0;
            ?>
            <p class="text-secondary">Você possui <strong><?= (int)$pend ?> tarefas</strong> para entregar.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card p-4 shadow-sm">
            <h6 class="fw-bold">Próxima Aula</h6>
            <p class="text-secondary">Veja em Ensalamento/Calendário (a implementar).</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card p-4 shadow-sm">
            <h6 class="fw-bold">Avisos</h6>
            <p class="text-secondary">Confira os comunicados.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body></html>
