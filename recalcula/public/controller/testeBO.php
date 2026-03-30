<?php
session_start();

require_once __DIR__ . '/../../src/database/calcDAO.php';
require_once __DIR__ . '/../../src/database/heDAO.php';
require_once __DIR__ . '/../../src/database/BolsafamDAO.php';
require_once __DIR__ . '/../../src/database/inssDAO.php';




$id_usuario = $_SESSION['idusuario'];
$acao = $_POST['acao'] ?? '';

switch ($acao) {

    case 'bolsa':
        $renda = (float)($_POST['renda'] ?? 0);
        $pessoas = (int)($_POST['pessoas'] ?? 0);
        $criancas06 = (int)($_POST['criancas06'] ?? 0);
        $criancas718 = (int)($_POST['criancas718'] ?? 0);

        // Pega os valores da tabela Bolsa Família
        $bolsaDAO = new BolsafamDAO();
        $bolsas = $bolsaDAO->list(); // retorna todos os registros do banco

        // Array associativo para referência rápida pelo 'regra'
        $valoresBolsafam = [];
        foreach ($bolsas as $b) {
            $valoresBolsafam[$b->regra] = (float)$b->valor;
        }

        // Calcula o valor da família usando os dados do banco
        $total = ($pessoas * ($valoresBolsafam['valor_base'] ?? 0)) +
                 ($criancas06 * ($valoresBolsafam['crianca_0_6'] ?? 0)) +
                 ($criancas718 * ($valoresBolsafam['crianca_7_18'] ?? 0));

        $rendaPorPessoa = $renda / max($pessoas,1);
        $limite = $valoresBolsafam['limite_renda'] ?? 0;
        $minimo = $valoresBolsafam['minimo'] ?? 0;

        if ($rendaPorPessoa <= $limite) {
            $valorFinal = ($total <= $minimo) ? $minimo : $total;
        } else {
            $valorFinal = 0;
        }

        // Para debug: mostra o array completo
        var_dump([
            'renda' => $renda,
            'pessoas' => $pessoas,
            'criancas06' => $criancas06,
            'criancas718' => $criancas718,
            'valoresBolsafam' => $valoresBolsafam,
            'total' => $total,
            'rendaPorPessoa' => $rendaPorPessoa,
            'valorFinal' => $valorFinal
        ]);

        break;

    default:
        
}
?>