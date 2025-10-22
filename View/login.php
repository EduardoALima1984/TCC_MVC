<?php
// View/login.php
session_start();
ini_set('display_errors','1'); error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['nome_form'] ?? '')==='frmLogin') {
  // LOGIN DE EXEMPLO (para teste das telas)
  // Em produção, validar no Controller/Model (UsuarioController/Usuario)
  if (isset($_POST['btnLogin'])) {
    $cpf   = preg_replace('/\D+/','', $_POST['txtLogin'] ?? '');
    $senha = $_POST['txtSenha'] ?? '';
    if ($cpf !== '' && $senha !== '') {
      $_SESSION['user'] = ['id'=>1,'nome'=>'Usuário de Teste','cpf'=>$cpf];
      header('Location: principal.php'); exit;
    } else {
      $erro = 'Informe CPF e senha.';
    }
  }
  if (isset($_POST['btnPrimeiroAcesso'])) {
    header('Location: dadosPessoais.php'); // leva ao cadastro/atualização
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<title>Login</title>
</head>
<body class="w3-light-grey">
<form action="" method="post" class="w3-container w3-card-4 w3-light-grey w3-text-blue w3-margin w3-display-middle" style="width: 30%;">
  <input type="hidden" name="nome_form" value="frmLogin" />
  <h2 class="w3-center">Login</h2>

  <?php if (!empty($erro)): ?>
    <p class="w3-text-red w3-center"><?= htmlspecialchars($erro) ?></p>
  <?php endif; ?>

  <div class="w3-row w3-section">
    <div class="w3-col" style="width:11%"><i class="w3-xxlarge fa fa-user"></i></div>
    <div class="w3-rest">
      <input class="w3-input w3-border w3-round-large" name="txtLogin" type="text" placeholder="Login CPF (ex.: 33333333333)">
    </div>
  </div>

  <div class="w3-row w3-section">
    <div class="w3-col" style="width:11%"><i class="w3-xxlarge fa fa-lock"></i></div>
    <div class="w3-rest">
      <input class="w3-input w3-border w3-round-large" name="txtSenha" type="password" placeholder="Senha">
    </div>
  </div>

  <div class="w3-row w3-section">
    <div class="w3-half" style="padding-right:6px;">
      <button name="btnLogin" class="w3-button w3-blue w3-block w3-round-large">Entrar</button>
    </div>
    <div class="w3-half" style="padding-left:6px;">
      <button name="btnPrimeiroAcesso" class="w3-button w3-cyan w3-block w3-round-large">Primeiro Acesso</button>
    </div>
  </div>
</form>
</body>
</html>
