<?php
session_start();
ini_set('display_errors','1'); error_reporting(E_ALL);
if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; }

require_once __DIR__.'/../Controller/UsuarioController.php';
require_once __DIR__.'/../Controller/FormacaoController.php';
require_once __DIR__.'/../Model/Usuario.php';

$usrCtl = new UsuarioController();
$forCtl = new FormacaoController();
$user   = $_SESSION['user'];
$flash  = null;


$uModel = new Usuario();
$emailBanco = '';
$dataBanco  = '';
if ($uModel->carregarUsuario($user['cpf'])) {  
  $emailBanco = (string)$uModel->getEmail();          
  $dataBanco  = (string)$uModel->getDataNascimento(); 
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  
  if (isset($_POST['btnAtualizar']) && ($_POST['form'] ?? '') === 'dados') {
    $_POST['txtID'] = $user['id']; 
    $ok = $usrCtl->atualizar($_POST);

    if ($ok) {
      
      $_SESSION['user']['nome'] = trim((string)($_POST['txtNome'] ?? $_SESSION['user']['nome']));
      $_SESSION['user']['cpf']  = preg_replace('/\D+/', '', (string)($_POST['txtCPF'] ?? $_SESSION['user']['cpf']));
      
      if (isset($_POST['txtEmail'])) {
        $_SESSION['user']['email'] = trim((string)$_POST['txtEmail']);
      }
      $flash = 'Dados atualizados!';
    } else {
      $flash = 'Falha ao atualizar (verifique CPF válido/único e campos obrigatórios).';
    }

   
    header('Location: principal.php#dPessoais'); exit;
  }

  
  if (isset($_POST['btnAddFA']) && ($_POST['form'] ?? '') === 'formacao') {
    $ok = $forCtl->add($user['id'], $_POST);
    $flash = $ok ? 'Formação adicionada!' : 'Falha ao adicionar formação.';
  }

 
  if (isset($_POST['btnDelFA']) && isset($_POST['idFA'])) {
    $ok = $forCtl->remove((int)$_POST['idFA'], $user['id']);
    $flash = $ok ? 'Formação removida!' : 'Falha ao remover formação.';
  }

  
  header('Location: principal.php'); exit;
}


$formacoes = $forCtl->listar($user['id']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<title>Principal</title>
<style>.w3-sidebar{width:120px} #main{margin-left:120px}</style>
</head>
<body class="w3-light-grey">

<nav class="w3-sidebar w3-bar-block w3-center w3-blue">
  <a href="#home" class="w3-bar-item w3-button"><i class="fa fa-home w3-xxlarge"></i><p>HOME</p></a>
  <a href="#dPessoais" class="w3-bar-item w3-button"><i class="fa fa-address-book-o w3-xxlarge"></i><p>Dados</p></a>
  <a href="#formacao" class="w3-bar-item w3-button"><i class="fa fa-mortar-board w3-xxlarge"></i><p>Formação</p></a>
  <a href="login.php" class="w3-bar-item w3-button w3-red"><i class="fa fa-sign-out w3-xxlarge"></i><p>Sair</p></a>
</nav>

<div class="w3-padding-large" id="main">
  <header class="w3-container w3-padding-32 w3-center" id="home">
    <h1 class="w3-text-cyan">SISTEMA DE CURRÍCULOS</h1>
    <p>Bem-vindo(a), <strong><?= htmlspecialchars($user['nome']) ?></strong></p>
    <?php if($flash): ?><p class="w3-panel w3-pale-green w3-border"><?= htmlspecialchars($flash) ?></p><?php endif; ?>
  </header>

  <!-- DADOS PESSOAIS -->
  <div class="w3-padding-64 w3-content w3-text-grey" id="dPessoais">
    <h2 class="w3-text-cyan">Dados Pessoais</h2>
    <form method="post" class="w3-row w3-light-grey w3-text-blue w3-margin" style="max-width:800px;">
      <input type="hidden" name="form" value="dados">
      <input type="hidden" name="txtID" value="<?= (int)$user['id'] ?>">

      <div class="w3-row w3-section">
        <div class="w3-col" style="width:11%;"><i class="w3-xxlarge fa fa-user"></i></div>
        <div class="w3-rest">
          <input class="w3-input w3-border w3-round-large" name="txtNome" type="text"
                 value="<?= htmlspecialchars($user['nome']) ?>" placeholder="Nome Completo" required>
        </div>
      </div>

      <div class="w3-row w3-section">
        <div class="w3-col" style="width:11%;"><i class="fa fa-id-card w3-xxlarge"></i></div>
        <div class="w3-rest">
          <input class="w3-input w3-border w3-round-large" name="txtCPF" type="text"
                 value="<?= htmlspecialchars($user['cpf']) ?>" placeholder="CPF (somente números)" maxlength="11">
        </div>
      </div>

      <div class="w3-row w3-section">
        <div class="w3-col" style="width:11%;"><i class="fa fa-calendar w3-xxlarge"></i></div>
        <div class="w3-rest">
          <input class="w3-input w3-border w3-round-large" name="txtData" type="date"
                 value="<?= htmlspecialchars($dataBanco) ?>">
        </div>
      </div>

      <div class="w3-row w3-section">
        <div class="w3-col" style="width:11%;"><i class="fa fa-envelope w3-xxlarge"></i></div>
        <div class="w3-rest">
          <input class="w3-input w3-border w3-round-large" name="txtEmail" type="email" placeholder="E-mail"
                 value="<?= htmlspecialchars($emailBanco) ?>">
        </div>
      </div>

      <button name="btnAtualizar" class="w3-button w3-blue w3-round-large">Atualizar</button>
    </form>
  </div>

  <!-- FORMAÇÃO -->
  <div class="w3-padding-64 w3-content w3-text-grey" id="formacao">
    <h2 class="w3-text-cyan">Formação</h2>

    <form method="post" class="w3-row w3-light-grey w3-text-blue w3-margin" style="max-width:800px;">
      <input type="hidden" name="form" value="formacao">
      <div class="w3-row w3-section">
        <div class="w3-half" style="padding-right:8px;">
          <label>Início</label>
          <input class="w3-input w3-border w3-round-large" name="txtInicioFA" type="date" required>
        </div>
        <div class="w3-half" style="padding-left:8px;">
          <label>Fim</label>
          <input class="w3-input w3-border w3-round-large" name="txtFimFA" type="date">
        </div>
      </div>

      <div class="w3-row w3-section">
        <div class="w3-col" style="width:7%;"><i class="w3-xxlarge fa fa-align-justify"></i></div>
        <div class="w3-rest">
          <input class="w3-input w3-border w3-round-large" name="txtDescricao" type="text"
                 placeholder="Ex.: Curso Técnico em Informática">
        </div>
      </div>

      <button name="btnAddFA" class="w3-button w3-blue w3-round-large">Adicionar</button>
    </form>

    <div class="w3-container" style="max-width:800px;">
      <table class="w3-table-all w3-centered">
        <thead><tr class="w3-blue"><th>Início</th><th>Fim</th><th>Descrição</th><th>Apagar</th></tr></thead>
        <tbody>
          <?php if(empty($formacoes)): ?>
            <tr><td colspan="4">Sem registros.</td></tr>
          <?php else: foreach($formacoes as $r): ?>
            <tr>
              <td><?= htmlspecialchars($r['inicio'] ? date('d/m/Y', strtotime($r['inicio'])) : '') ?></td>
              <td><?= htmlspecialchars($r['fim'] ? date('d/m/Y', strtotime($r['fim'])) : '') ?></td>
              <td><?= htmlspecialchars($r['descricao'] ?? '') ?></td>
              <td>
                <form method="post" onsubmit="return confirm('Remover este item?');" style="display:inline;">
                  <input type="hidden" name="idFA" value="<?= (int)$r['idformacaoAcademica'] ?>">
                  <button name="btnDelFA" class="w3-button w3-red w3-round">Apagar</button>
                </form>
              </td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>
