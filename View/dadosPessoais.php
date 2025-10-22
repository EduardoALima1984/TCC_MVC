<?php
// View/dadosPessoais.php
session_start();
ini_set('display_errors','1'); error_reporting(E_ALL);

if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; }

require_once __DIR__.'/../Controller/UsuarioController.php';
require_once __DIR__.'/../Model/Usuario.php';

$user = $_SESSION['user'];


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btnAtualizar'])) {
  
  $_POST['txtID'] = $user['id'];

  $ok = (new UsuarioController())->atualizar($_POST);

  if ($ok) {
    
    $_SESSION['user']['nome'] = trim((string)($_POST['txtNome'] ?? $_SESSION['user']['nome']));
    $_SESSION['user']['cpf']  = preg_replace('/\D+/', '', (string)($_POST['txtCPF'] ?? $_SESSION['user']['cpf']));
    $_SESSION['flash_ok'] = 'Dados atualizados!';
  } else {
    $_SESSION['flash_err'] = 'Falha ao atualizar (verifique CPF válido/único e campos obrigatórios).';
  }

  header('Location: dadosPessoais.php'); 
  exit;
}


$uModel = new Usuario();
$emailBanco = '';
$dataBanco  = '';

if ($uModel->carregarUsuario($user['cpf'])) {        
  $emailBanco = (string)$uModel->getEmail();
  $dataBanco  = (string)$uModel->getDataNascimento(); 
}


$flash_ok  = $_SESSION['flash_ok']  ?? null;
$flash_err = $_SESSION['flash_err'] ?? null;
unset($_SESSION['flash_ok'], $_SESSION['flash_err']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<title>Dados Pessoais</title>
</head>
<body class="w3-light-grey">
<div class="w3-padding-64 w3-content w3-text-grey" style="max-width:800px;">
  <h2 class="w3-text-cyan">Dados Pessoais</h2>

  <?php if ($flash_ok): ?>
    <div class="w3-panel w3-pale-green w3-border"><?= htmlspecialchars($flash_ok) ?></div>
  <?php endif; ?>
  <?php if ($flash_err): ?>
    <div class="w3-panel w3-pale-red w3-border"><?= htmlspecialchars($flash_err) ?></div>
  <?php endif; ?>

  <form method="post" class="w3-row w3-light-grey w3-text-blue w3-margin">
    <input class="w3-input w3-border w3-round-large" name="txtID" type="hidden" value="<?= (int)$user['id'] ?>">

    <div class="w3-row w3-section">
      <div class="w3-col" style="width:11%;"><i class="w3-xxlarge fa fa-user"></i></div>
      <div class="w3-rest">
        <input class="w3-input w3-border w3-round-large" name="txtNome" type="text"
               placeholder="Nome Completo" value="<?= htmlspecialchars($user['nome']) ?>" required>
      </div>
    </div>

    <div class="w3-row w3-section">
      <div class="w3-col" style="width:11%;"><i class="w3-xxlarge fa fa-id-card"></i></div>
      <div class="w3-rest">
        <input class="w3-input w3-border w3-round-large" name="txtCPF" type="text"
               placeholder="CPF (somente números)" value="<?= htmlspecialchars($user['cpf']) ?>" maxlength="11">
      </div>
    </div>

    <div class="w3-row w3-section">
      <div class="w3-col" style="width:11%;"><i class="w3-xxlarge fa fa-calendar"></i></div>
      <div class="w3-rest">
        <input class="w3-input w3-border w3-round-large" name="txtData" type="date"
               value="<?= htmlspecialchars($dataBanco) ?>">
      </div>
    </div>

    <div class="w3-row w3-section">
      <div class="w3-col" style="width:11%;"><i class="w3-xxlarge fa fa-envelope"></i></div>
      <div class="w3-rest">
        <input class="w3-input w3-border w3-round-large" name="txtEmail" type="email"
               placeholder="E-mail" value="<?= htmlspecialchars($emailBanco) ?>">
      </div>
    </div>

    <button name="btnAtualizar" class="w3-button w3-blue w3-round-large">Atualizar</button>
    <a href="principal.php#dPessoais" class="w3-button w3-grey w3-round-large">Voltar</a>
  </form>
</div>
</body>
</html>
