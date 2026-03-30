<?php
require_once __DIR__ . '/../../src/model/Login.php';
require_once __DIR__ . '/../../src/database/bolsafamDAO.php';
require_once __DIR__ . '/../../src/model/Bolsafam.php';
require_once __DIR__ . '/../../src/database/CalcDAO.php';

session_start();
Login::verificaSessao();

$objBolsafam = new Bolsafam();
$bolsafamDAO = new bolsafamDAO();
$puxaResulta = $bolsafamDAO->list($objBolsafam);

$resultado = "";


if (isset($_POST['acao'])) {

  $renda = (float)($_POST['renda'] ?? 0);
  $pessoas = (int)($_POST['pessoas'] ?? 0);
  $criancas06 = (int)($_POST['criancas06'] ?? 0);
  $criancas718 = (int)($_POST['criancas718'] ?? 0);

  if ($pessoas <= 0) {
    $resultado = "Quantidade de pessoas inválida";
  } else {

    $rendaPorPessoa = $renda / $pessoas;

   
    if ($rendaPorPessoa > 218) {

      $resultado = "Sua família não tem direito ao Bolsa Família";

      $calcDAO = new CalcDAO();
      $calcDAO->insert($_SESSION['idusuario'], 'bolsa', $renda, 0);

    } else {

    
      $valores = [];
      foreach ($puxaResulta as $r) {
        $valores[$r->regra] = (float)$r->valor;
      }

      $total = ($pessoas * ($valores['pessoas'] ?? 142)) +
               ($criancas06 * ($valores['criacas06'] ?? 150)) +
               ($criancas718 * ($valores['criacas718g'] ?? 50));

      if ($total < 600) {
        $total = 600;
      }

      $calcDAO = new CalcDAO();
      $calcDAO->insert($_SESSION['idusuario'], 'bolsa', $renda, $total);

      $resultado = "Bolsa Família: R$ " . number_format($total, 2, ',', '.');
    }
  }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="../view/css/estilo.css" rel="stylesheet">
  <title>Bolsa família - Recalcula</title>
</head>

<body>

<header>
  <h1 class="logo">
    <nav><a href="calc.php">Recalcula</a></nav>
  </h1>
  <button onclick="document.getElementById('menu').classList.add('aberto')">☰</button>
</header>

<div id="menu">
  <button onclick="document.getElementById('menu').classList.remove('aberto')">✕ Fechar</button>
  <a href="calc.php">Calculadoras</a>
  <a href="decimo.php">Décimo Terceiro</a>
  <a href="fgts.php">FGTS</a>
  <a href="inss.php">INSS</a>
  <a href="horaextra.php">Hora Extra</a>
  <a href="bolsafamilia.php">Bolsa Família</a>
  <a href="usuariopag.php">Configurar Usuário</a>
  <a href="../controller/logoutBO.php">Sair</a>
</div>

<section id="login" class="login">
  <div class="caixa-login">
    <div class="icone2" align="center">👨‍👩‍👧‍👦</div>

    <h2>Bolsa família</h2>
    <p>Informe seus dados</p>

    <form id="formBolsa" action="bolsafamilia.php" method="post">

      <div class="grupo-input">
        <label>Quanto que é a renda familiar dividida pea quantidade de membros?</label>
        <input type="number" name="renda" required>
      </div>

      <div class="grupo-input">
        <label>Quantas pessoas tem na sua família?</label>
        <input type="number" name="pessoas" required>
      </div>

      <div class="grupo-input">
        <label>Quantas crianças entre 0 e 6 anos?</label>
        <input type="number" name="criancas06" required>
      </div>

      <div class="grupo-input">
        <label>Quantas crianças/adolescentes (7 a 18)?</label>
        <input type="number" name="criancas718" required>
      </div>

      <button type="submit" class="botao botao-login" name="acao">
        Ver resultado
      </button>

      <br><br>

      
      <?php if (!empty($resultado)): ?>
        <h3><?= $resultado ?></h3>
      <?php endif; ?>

    </form>
  </div>
</section>

<footer>
  <p>Recalcula</p>
</footer>

</body>
</html>