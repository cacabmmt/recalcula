<?php
session_start();

require_once __DIR__ . '/../../src/database/calcDAO.php';
require_once __DIR__ . '/../../src/database/heDAO.php';
require_once __DIR__ . '/../../src/database/BolsafamDAO.php';
require_once __DIR__ . '/../../src/database/inssDAO.php';

$id_usuario = $_SESSION['idusuario'] ?? 0;
$acao = $_POST['acao'] ?? '';

$calcDAO = new CalcDAO();

switch ($acao) {

    // ================= BOLSA FAMÍLIA =================
    case 'bolsa':

    $renda = (float)($_POST['renda'] ?? 0);
    $pessoas = (int)($_POST['pessoas'] ?? 0);
    $criancas06 = (int)($_POST['criancas06'] ?? 0);
    $criancas718 = (int)($_POST['criancas718'] ?? 0);

    
    if ($pessoas <= 0) {
        echo "Quantidade de pessoas inválida";
        break;
    }

   
    $rendaPorPessoa = $renda / $pessoas;

    if ($rendaPorPessoa > 218) {

        echo "Sua família NÃO tem direito ao Bolsa Família";

        $calcDAO->insert($id_usuario, 'bolsa', $renda, 0);

        break; 
    }

  

    $bolsaDAO = new BolsafamDAO();
    $regras = $bolsaDAO->list();

    $valores = [];
    foreach ($regras as $r) {
        $valores[$r->regra] = (float)$r->valor;
    }

    $total = ($pessoas * ($valores['pessoas'] ?? 142)) +
             ($criancas06 * ($valores['criacas06'] ?? 150)) +
             ($criancas718 * ($valores['criacas718g'] ?? 50));

    if ($total < 600) {
        $total = 600;
    }

    $calcDAO->insert($id_usuario, 'bolsa', $renda, $total);

    echo "Bolsa Família: R$ " . number_format($total, 2, ',', '.');

    break;

    // ================= INSS =================
    case 'inss':

        $renda = (float)($_POST['renda'] ?? 0);

        
        if ($renda <= 1518.00) {
            $inss = $renda * 0.075;
        } elseif ($renda <= 2793.88) {
            $inss = $renda * 0.09;
        } elseif ($renda <= 4190.83) {
            $inss = $renda * 0.12;
        } else {
            $inss = $renda * 0.14;
        }

        $calcDAO->insert($id_usuario, 'inss', $renda, $inss);

        echo "INSS: R$ " . number_format($inss, 2, ',', '.');

        break;


    // ================= DÉCIMO =================
    case 'decimo':

        $renda = (float)($_POST['renda'] ?? 0);
        $meses = (int)($_POST['meses'] ?? 12);

        $decimo = ($renda / 12) * $meses;

        $calcDAO->insert($id_usuario, 'decimo', $renda, $decimo);

        echo "Décimo: R$ " . number_format($decimo, 2, ',', '.');

        break;


    // ================= FGTS =================
    case 'fgts':

        $renda = (float)($_POST['renda'] ?? 0);

      
        $fgts = $renda * 0.08;

        $calcDAO->insert($id_usuario, 'fgts', $renda, $fgts);

        echo "FGTS: R$ " . number_format($fgts, 2, ',', '.');

        break;


    // ================= HORA EXTRA =================
    case 'horaextra':

        $renda = (float)($_POST['renda'] ?? 0);
        $jornada = (float)($_POST['jornada'] ?? 0);
        $henoturno = (float)($_POST['henoturno'] ?? 0);
        $hedomingo = (float)($_POST['hedomingo'] ?? 0);
        $henormal = (float)($_POST['henormal'] ?? 0);

        $valorHora = ($jornada > 0) ? $renda / ($jornada * 4) : 0;

       
        $resultado =
            ($valorHora * $henoturno * 1.7) +
            ($valorHora * $hedomingo * 2.0) +
            ($valorHora * $henormal * 1.5);

        $calcDAO->insert($id_usuario, 'horaextra', $renda, $resultado);

        echo "Hora Extra: R$ " . number_format($resultado, 2, ',', '.');

        break;


    // ================= ERRO =================
    default:
        echo "Ação inválida";
        break;
}