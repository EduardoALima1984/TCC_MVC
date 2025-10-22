<?php
session_start();
if (!isset($_SESSION['user'])) {
  
  header('Location: ../login.php'); exit;
}
require_once __DIR__.'/../Controller/FormacaoController.php';
$ctl = new FormacaoController();
$iduser = (int)$_SESSION['user']['id'];
$erro=null;

if ($_SERVER['REQUEST_METHOD']==='POST') {
  try {
    if (isset($_POST['btnAddOF'])) {
      if (!$ctl->add($iduser, $_POST)) throw new RuntimeException('Falha ao inserir.');
      header('Location: outrasFormacoes.php'); exit;
    }
    if (isset($_POST['del'])) {
      $ctl->remove((int)($_POST['id'] ?? 0));
      header('Location: outrasFormacoes.php'); exit;
    }
  } catch (Throwable $e) { $erro=$e->getMessage(); }
}
$lista = $ctl->listar($iduser);
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<title>Outras Formações</title>
</head>
<body class="w3-light-grey">

<div class="w3-padding-32 w3-content w3-text-grey" style="max-width:900px">
  <h2 class="w3-text-cyan">Outras Formações</h2>
  <?php if($erro): ?><p class="w3-text-red"><?=htmlspecialchars($erro)?></p><?php endif; ?>

  
  <form method="post" class="w3-row w3-light-grey w3-text-blue w3-margin">
    <div class="w3-row w3-center">
      <div class="w3-col" style="width:50%;">Data Inicial</div>
      <div class="w3-rest">Data Final</div>
    </div>

    <div class="w3-row w3-section">
      <div class="w3-col" style="width:45%;">
        <div class="w3-col" style="width:15%;"><i class="w3-xxlarge fa fa-calendar"></i></div>
        <div class="w3-rest"><input class="w3-input w3-border w3-round-large" name="txtInicioOF" type="date"></div>
      </div>
      <div class="w3-rest">
        <div class="w3-col w3-margin-left" style="width:13%;"><i class="w3-xxlarge fa fa-calendar"></i></div>
        <div class="w3-rest"><input class="w3-input w3-border w3-round-large" name="txtFimOF" type="date"></div>
      </div>
    </div>

    <div class="w3-row w3-section">
      <div class="w3-col" style="width:7%;"><i class="w3-xxlarge fa fa-align-justify"></i></div>
      <div class="w3-rest">
        <input class="w3-input w3-border w3-round-large" name="txtDescOF" type="text" placeholder="Ex.: Curso de Inglês - English City">
      </div>
    </div>

    <div class="w3-row w3-section">
      <div class="w3-center">
        <button name="btnAddOF" class="w3-button w3-blue w3-round-large" style="width:20%;">
          <i class="fa fa-user-plus"></i> Adicionar
        </button>
      </div>
    </div>
  </form>

  
  <div class="w3-container">
    <table class="w3-table-all w3-centered">
      <thead>
        <tr class="w3-center w3-blue">
          <th>Início</th>
          <th>Fim</th>
          <th>Descrição</th>
          <th>Apagar</th>
        </tr>
      </thead>
      <tbody>
        <?php if(empty($lista)): ?>
          <tr><td colspan="4">Sem registros.</td></tr>
        <?php else: foreach($lista as $r): ?>
          <tr>
            <td><?= htmlspecialchars(date('d/m/Y', strtotime($r['inicio']))) ?></td>
            <td><?= htmlspecialchars($r['fim'] ? date('d/m/Y', strtotime($r['fim'])) : '') ?></td>
            <td><?= htmlspecialchars($r['descricao'] ?? '') ?></td>
            <td>
              <form method="post" onsubmit="return confirm('Apagar este item?')">
                <input type="hidden" name="id" value="<?= (int)$r['idformacaoAcademica'] ?>">
                <button name="del" class="w3-button w3-red w3-round">Apagar</button>
              </form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>