<?php
session_start();
if (!isset($_SESSION['user'])) { header('Location: ../login.php'); exit; }
require_once __DIR__.'/../Controller/ExperienciaController.php';
$ctl = new ExperienciaController();
$iduser = (int)$_SESSION['user']['id'];

if ($_SERVER['REQUEST_METHOD']==='POST') {
  if (isset($_POST['add'])) { $ctl->add($iduser, $_POST); }
  if (isset($_POST['del'])) { $ctl->remove((int)$_POST['id']); }
  header('Location: experiencia_profissional.php'); exit;
}
$lista = $ctl->listar($iduser);
?>
<!doctype html><html lang="pt-BR"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<title>Experiência Profissional</title>
</head><body class="w3-light-grey">
<div class="w3-content" style="max-width:900px">
  <h2 class="w3-text-cyan">Experiência Profissional</h2>
  <form method="post" class="w3-row w3-light-grey w3-text-blue w3-margin">
    <div class="w3-row w3-section">
      <div class="w3-half"><label>Início</label><input class="w3-input w3-border" type="date" name="inicio"></div>
      <div class="w3-half"><label>Fim</label><input class="w3-input w3-border" type="date" name="fim"></div>
    </div>
    <div class="w3-row w3-section">
      <div class="w3-half"><label>Empresa</label><input class="w3-input w3-border" type="text" name="empresa"></div>
      <div class="w3-half"><label>Descrição</label><input class="w3-input w3-border" type="text" name="descricao"></div>
    </div>
    <button name="add" class="w3-button w3-blue w3-round">Adicionar</button>
  </form>

  <table class="w3-table-all w3-centered">
    <thead><tr class="w3-blue"><th>Início</th><th>Fim</th><th>Empresa</th><th>Descrição</th><th>Apagar</th></tr></thead>
    <tbody>
      <?php if(empty($lista)): ?><tr><td colspan="5">Sem registros.</td></tr>
      <?php else: foreach($lista as $r): ?>
        <tr>
          <td><?= htmlspecialchars($r['inicio']?date('d/m/Y',strtotime($r['inicio'])):'') ?></td>
          <td><?= htmlspecialchars($r['fim']?date('d/m/Y',strtotime($r['fim'])):'') ?></td>
          <td><?= htmlspecialchars($r['empresa'] ?? '') ?></td>
          <td><?= htmlspecialchars($r['descricao'] ?? '') ?></td>
          <td>
            <form method="post" onsubmit="return confirm('Remover?')">
              <input type="hidden" name="id" value="<?= (int)$r['idexperienciaprofissional'] ?>">
              <button name="del" class="w3-button w3-red w3-round">Apagar</button>
            </form>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>
</body></html>