<?php
require_once __DIR__ . '/../../src/model/Login.php';
require_once __DIR__ . '/../../src/database/CalcDAO.php';

session_start();
Login::verificaSessao();

$resultado = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $salario = (float)($_POST['salario'] ?? 0);

    if ($salario <= 0) {
        $resultado = "Valor inválido ou não inserido";
    } else {

       
        if ($salario <= 1518.00) {
            $inss = $salario * 0.075;
            $aliquota = "7.5%";
        } elseif ($salario <= 2793.88) {
            $inss = $salario * 0.09;
            $aliquota = "9%";
        } elseif ($salario <= 4190.83) {
            $inss = $salario * 0.12;
            $aliquota = "12%";
        } else {
            $inss = $salario * 0.14;
            $aliquota = "14%";
        }

        
        $calcDAO = new CalcDAO();
        $calcDAO->insert($_SESSION['idusuario'], 'inss', $salario, $inss);

        
        $resultado = "
        <p><strong>Salário:</strong><br>
        R$ " . number_format($salario, 2, ',', '.') . "</p>

        <p><strong>Alíquota aplicada:</strong><br>
        $aliquota</p>

        <p><strong>Contribuição INSS:</strong><br>
        R$ " . number_format($inss, 2, ',', '.') . "</p>
        ";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="../view/css/estilo.css" rel="stylesheet">
  <title>INSS - Recalcula</title>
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
    <div class="icone2" align="center">👴</div>

    <h2>INSS</h2>
    <p>Informe seus dados</p>

    <form method="post">

      <div class="grupo-input">
        <label>Qual o seu salário?</label>
        <input type="number" name="salario" required>
      </div>

      <button type="submit" class="botao botao-login">
        Ver resultado
      </button>
    </form>

   
    <div id="resultado" style="margin-top:15px; font-weight:bold;">
      <?php if (!empty($resultado)) echo $resultado; ?>
    </div>

  </div>
</section>

<footer>
  <p>Recalcula</p>
</footer>

</body>
</html>