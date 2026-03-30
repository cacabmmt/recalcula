<?php
require_once __DIR__ . '/../../src/model/Login.php';
require_once __DIR__ . '/../../src/database/CalcDAO.php';

session_start();
Login::verificaSessao();

$resultado = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $salario = (float)($_POST['salario'] ?? 0);
    $jornada = (float)($_POST['jornada'] ?? 0);
    $noturna = (float)($_POST['noturna'] ?? 0);
    $domingo = (float)($_POST['domingo'] ?? 0);
    $normal = (float)($_POST['normal'] ?? 0);

    if ($salario <= 0 || $jornada <= 0) {
        $resultado = "Valores inválidos ou não inseridos";
    } else {

    
        $horasMes = $jornada * 4;
        $valorHora = $salario / $horasMes;

        $heNoturna = $valorHora * $noturna * 1.7;
        $heDomingo = $valorHora * $domingo * 2.0;
        $heNormal = $valorHora * $normal * 1.5;

        $total = $heNoturna + $heDomingo + $heNormal;

        
        $calcDAO = new CalcDAO();
        $calcDAO->insert($_SESSION['idusuario'], 'horaextra', $salario, $total);

        
        $resultado = "
        <p><strong>Valor da hora:</strong><br>
        R$ " . number_format($valorHora, 2, ',', '.') . "</p>

        <p><strong>Hora extra noturna:</strong><br>
        R$ " . number_format($heNoturna, 2, ',', '.') . "</p>

        <p><strong>Hora extra domingo/feriado:</strong><br>
        R$ " . number_format($heDomingo, 2, ',', '.') . "</p>

        <p><strong>Hora extra normal:</strong><br>
        R$ " . number_format($heNormal, 2, ',', '.') . "</p>

        <p><strong>Total:</strong><br>
        R$ " . number_format($total, 2, ',', '.') . "</p>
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
  <title>Hora extra - Recalcula</title>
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
    <div class="icone2" align="center">🕰️</div>

    <h2>Hora extra</h2>
    <p>Informe seus dados</p>

   
    <form method="post">

      <div class="grupo-input">
        <label>Qual o seu salário?</label>
        <input type="number" name="salario" required>
      </div>

      <div class="grupo-input">
        <label>Qual a sua jornada semanal?</label>
        <input type="number" name="jornada" required>
      </div>

      <div class="grupo-input">
        <label>Horas extras noturnas?</label>
        <input type="number" name="noturna" required>
      </div>

      <div class="grupo-input">
        <label>Horas extras domingo/feriado?</label>
        <input type="number" name="domingo" required>
      </div>

      <div class="grupo-input">
        <label>Horas extras normais?</label>
        <input type="number" name="normal" required>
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