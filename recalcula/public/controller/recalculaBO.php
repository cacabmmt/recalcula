<?php

require_once __DIR__ . '/../../src/database/CalculadoraDAO.php';


//============================

$acao = $_POST['acao'] ?? $_GET['acao'] ?? '';
//ALTERAR!!!!!!!!!!!!!!!!!!!!!!!!!!!!
if ($acao === '') {
    header('Location: ../view/CalculadoraDAO.php');
    exit;
}

//============================

switch ($acao) {
    case 'decimoterceiro':

        /*$t_iddecimo = $_POST['iddecimo'] ?? '';
        $t_mes_trabalho = $_POST['mes_trabalho'] ?? '';

        if ($t_iddecimo === '' || $t_mes_trabalho === '') {
        }

        $calculadora = new Calculadora();
        $calculadora->iddecimo = $t_iddecimo;*/


        break;

    case 'fgts':

        break;

    case 'inss':

        break;

    case 'horaextra':

        break;

    case 'bolsafam':

        require_once __DIR__ . '/../../public/view/bolsafam.php';

        $renda = (float) $_POST['renda'] ?? 0;
        $pessoas = (int) $_POST['pessoas'] ?? '';
        $criancas06 = (int) $_POST['criancas06'] ?? '';
        $criancas718 = (int) $_POST['criancas718'] ?? '';

        $valorBase = $pessoas * 142;
        $valorCriancas06 = $criancas06 * 150;
        $valorCriancas718 = $criancas718 * 50;

        $rendaPorPessoa = $renda / $pessoa;

        $total = $valorBase + $valorCriancas06 + $valorCriancas718;


        if ($rendaPorPessoa <= 218) {
            if ($total <= 600) {
                $resultado = "O valor do Bolsa Família é R$ 600,00";
            } else {
                $resultado = "O valor do Bolsa Família é R$ " . number_format($total, 2, ',', '.');
            }
        } else {
            $resultado =  "Desculpe, a sua família não tem direito ao benefício.";
        }

        echo $resultado;


        break;

    //ALTERAR
    default:
        header('Location: ../view/listaseries.php');
        exit;
}


/* case 'inserir':

            $t_nomeserie = $_POST['nome'] ?? '';
            $t_streaming = $_POST['streaming'] ?? '';
            $t_genero = $_POST['genero'] ?? '';

            if($t_nomeserie === '' || $t_streaming === ''){
                header('Location: ../view/listaseries.php?erro=campos');
                exit;
            }

            $serie = new Serie();
            $serie->nomeserie = $t_nomeserie;
            $serie->streaming = $t_streaming;
            $serie->genero = $t_genero;

            $dao = new SerieDAO();

            if($dao->insert($serie)){
                header('Location: ../view/listaseries.php?msg=inserido');
            }else{
                header('Location: ../view/listaseries.php?erro=salvar');
            }
        break;
        case 'alterar':
            $id = intval($_POST['idserie']) ?? 0;
            $t_nomeserie = $_POST['nome'] ?? '';
            $t_streaming = $_POST['streaming'] ?? '';
            $t_genero = $_POST['genero'] ?? '';

            if($id === 0 || $t_nomeserie === '' || $t_streaming === ''){
                header('Location: ../view/listaseries.php?erro=campos&idserie='.$id);
                exit;    
            }

            $serie = new Serie();
            $serie->nomeserie = $t_nomeserie;
            $serie->streaming = $t_streaming;
            $serie->genero = $t_genero;
            $serie->idserie = $id;
            
            $dao = new SerieDAO();

            if($dao->update($serie) > 0){
                header('Location: ../view/listaseries.php?msg=alterado');
            }else{
                header('Location: ../view/listaseries.php?erro=salvar&idserie='.$id);
            }
        break;*/
