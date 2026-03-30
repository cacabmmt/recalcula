<?php
session_start();
require_once __DIR__ . '/../../src/model/Login.php';
require_once __DIR__ . '/../../src/database/HistoricoDAO.php';

Login::verificaSessao();
$id_usuario = $_SESSION['idusuario'] ?? 0;

$historicoDAO = new HistoricoDAO();
$puxaDado = $historicoDAO->listarPorUsuario($id_usuario) ?? [];

$resultadosFiltrados = [];

if (isset($_GET['acao']) && $_GET['acao'] === 'buscar') {
    $tipo = $_GET['calculadora'] ?? '';
    $data = $_GET['data'] ?? '';

    foreach ($puxaDado as $dado) {

        if (!empty($data) && $dado->data != $data) continue;

        if (!empty($tipo)) {
            if ($tipo == 1 && empty($dado->idbolsafam)) continue;
            if ($tipo == 2 && empty($dado->iddecimo)) continue;
            if ($tipo == 3 && empty($dado->idfgts)) continue;
            if ($tipo == 4 && empty($dado->idhe)) continue;
            if ($tipo == 5 && empty($dado->idinss)) continue;
        }

        $resultadosFiltrados[] = $dado;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../view/css/estilo.css" rel="stylesheet">
    <title>Histórico - Recalcula</title>
</head>
<body>

<header>
    <h1 class="logo"><nav><a href="calc.php">Recalcula</a></nav></h1>
    <button onclick="document.getElementById('menu').classList.add('aberto')">☰</button>
</header>

<div id="menu">
    <button onclick="document.getElementById('menu').classList.remove('aberto')">✕ Fechar</button>
    <a href="index.php">Início</a>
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

        <form action="historicocalc.php" method="get">
            <h2>Histórico de cálculos</h2>

            <div class="campo-grupo">
                <label>Calculadora</label>
                <select name="calculadora" class="campo-select">
                    <option value="">Selecione...</option>
                    <option value="1">Bolsa Família</option>
                    <option value="2">Décimo Terceiro</option>
                    <option value="3">FGTS</option>
                    <option value="4">Hora Extra</option>
                    <option value="5">INSS</option>
                </select>
            </div>

            <div class="campo-grupo">
                <label>Data</label>
                <select name="data" class="campo-select">
                    <option value="">Selecione...</option>
                    <?php foreach ($puxaDado as $value): ?>
                        <option value="<?= htmlspecialchars($value->data) ?>">
                            <?= htmlspecialchars($value->data) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="botao botao-login" name="acao" value="buscar">
                Buscar
            </button>
        </form>

        <br><br>

        <?php if (!empty($resultadosFiltrados)): ?>
            <h3>Resultados:</h3>
            <?php foreach ($resultadosFiltrados as $r): ?>
                <div style="margin-bottom:15px; border-bottom:1px solid #ccc; padding-bottom:10px;">
                    <p><strong>Data:</strong> <?= htmlspecialchars($r->data) ?></p>
                    <p><strong>Valor original:</strong> R$ <?= number_format($r->valor_original, 2, ',', '.') ?></p>
                    <p><strong>Resultado:</strong> R$ <?= number_format($r->resultado, 2, ',', '.') ?></p>
                </div>
            <?php endforeach; ?>
        <?php elseif (isset($_GET['acao'])): ?>
            <p style="color:red;">Nenhum resultado encontrado.</p>
        <?php endif; ?>

    </div>
</section>

<footer>
    <p>Recalcula</p>
</footer>

</body>
</html>