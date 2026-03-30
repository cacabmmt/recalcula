<?php
require_once __DIR__ . '/../../src/model/Login.php';
require_once __DIR__ . '/../../src/database/CalcDAO.php';

session_start();
Login::verificaSessao();

$resultado = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $salario = (float)($_POST['salario'] ?? 0);
    $meses = (int)($_POST['meses'] ?? 0);

    if ($salario <= 0 || $meses <= 0) {
        $resultado = "Valores inválidos ou não inseridos";
    } else {

        
        $decimoBruto = ($salario / 12) * $meses;

        $primeiraParcela = $decimoBruto / 2;
        $segundaParcelaBruta = $decimoBruto / 2;

        $descontoINSS = $decimoBruto * 0.14;

        $segundaParcelaLiquida = $segundaParcelaBruta - $descontoINSS;

      
        $calcDAO = new CalcDAO();
        $calcDAO->insert($_SESSION['idusuario'], 'decimo', $salario, $decimoBruto);

        
        $resultado = "
        <p><strong>Décimo terceiro bruto:</strong><br>
        R$ " . number_format($decimoBruto, 2, ',', '.') . "</p>

        <p><strong>1ª parcela (sem descontos):</strong><br>
        R$ " . number_format($primeiraParcela, 2, ',', '.') . "</p>

        <p><strong>Desconto de INSS (14%):</strong><br>
        - R$ " . number_format($descontoINSS, 2, ',', '.') . "</p>

        <p><strong>2ª parcela (com INSS):</strong><br>
        R$ " . number_format($segundaParcelaLiquida, 2, ',', '.') . "</p>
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
    <title>Décimo terceiro - Recalcula</title>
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

        <div class="icone2" align="center">💳</div>
        <h2>Décimo terceiro</h2>
        <p>Informe seus dados</p>

       
        <form method="post">

            <div class="grupo-input">
                <label>Qual o seu salário?</label>
                <input type="number" name="salario" step="0.01" required>
            </div>

            <div class="grupo-input">
                <label>Quantos meses trabalhou?</label>
                <input type="number" name="meses" min="1" max="12" required>
            </div>

            <button type="submit" class="botao botao-login">
                Ver resultado
            </button>
        </form>

       
        <div id="resultado" style="margin-top:15px; font-weight:bold; text-align:center;">
            <?php if (!empty($resultado)) echo $resultado; ?>
        </div>

    </div>
</section>

<footer>
    <p>Recalcula</p>
</footer>

</body>
</html>