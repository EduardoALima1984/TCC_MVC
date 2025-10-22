<?php
// View/formacao.php
session_start();
ini_set('display_errors','1'); error_reporting(E_ALL);
if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<title>Formação Acadêmica</title>
</head>
<body class="w3-light-grey">
<div class="w3-padding-64 w3-content w3-text-grey" style="max-width:800px;">
  <h2 class="w3-text-cyan">Formação</h2>

  <form method="post" class="w3-row w3-light-grey w3-text-blue w3-margin">
    <div class="w3-row w3-section">
      <div class="w3-half" style="padding-right:8px;">
        <label>Início</label>
        <input class="w3-input w3-border w3-round-large" name="txtInicioFA" type="date">
      </div>
      <div class="w3-half" style="padding-left:8px;">
        <label>Fim</label>
        <input class="w3-input w3-border w3-round-large" name="txtFimFA" type="date">
      </div>
    </div>

    <div class="w3-row w3-section">
      <div class="w3-col" style="width:7%;"><i class="w3-xxlarge fa fa-align-justify"></i></div>
      <div class="w3-rest"><input class="w3-input w3-border w3-round-large" name="txtDescricao" type="text" placeholder="Ex.: Curso Técnico em Informática"></div>
    </div>

    <button name="btnAtualizar" class="w3-button w3-blue w3-round-large">Adicionar/Atualizar</button>
    <a href="principal.php#formacao" class="w3-button w3-grey w3-round-large">Voltar</a>
  </form>

  <div class="w3-container">
    <table class="w3-table-all w3-centered">
      <thead><tr class="w3-blue"><th>Início</th><th>Fim</th><th>Descrição</th><th>Apagar</th></tr></thead>
      <tbody><tr><td colspan="4">Integre aqui a listagem do Controller (FormacaoController).</td></tr></tbody>
    </table>
  </div>
</div>
</body>
</html>
