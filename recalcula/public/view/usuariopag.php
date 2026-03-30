<?php

require_once __DIR__ . '/../../src/model/Login.php';
require_once __DIR__ . '/../../src/model/Usuario.php';
require_once __DIR__ . '/../../src/database/UsuarioDAO.php';

Login::verificaSessao();
$objUsuario = new Usuario();
$objUsuario->idusuario = intval($_SESSION['idusuario']);

$usuarioDAO = new UsuarioDAO();
$usuarioLogado = $usuarioDAO->getById($objUsuario);


//mensagens

$textoErro = '';
if (isset($_GET['erro'])) {
    $t_erro = $_GET['erro'];
    switch ($t_erro) {
        case 'campos':
            $textoErro = 'Existem campos não preenchidos.';
            break;
        case 'salvar':
            $textoErro = 'Problema ao salvar o campo.';
            break;
        case 'id':
            $textoErro = 'Campo não encontrado.';
            break;
    }
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../view/css/estilo.css" rel="stylesheet">
    <title>Usuário - Recalcula</title>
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
        <a href="bolsafam.php">Bolsa Família</a>
        <a href="usuariopag.php">Configurar Usuário</a>
        <a href="../controller/logoutBO.php">Sair</a>
    </div>


    <section id="login" class="login">
        <div class="caixa-login">
            <h2>Visualize seus dados</h2>



            <?php if (!empty($usuarioLogado->foto)): ?>
                <img src="../<?php echo $usuarioLogado->foto; ?>" alt="Foto de perfil" class="foto-perfil">
            <?php else: ?>
                <div class="foto-perfil foto-perfil-placeholder"> <img src="../uploads/usuarios/usuario.jpg" alt="Foto de perfil"
                        class="foto-perfil"> </div>
            <?php endif; ?>


            <div>
                <br>
                <p class="saudacao">Olá, <strong><?= $usuarioLogado->nomeusuario; ?></strong>! Estes são os seus dados atuais:</p>
                <br>
            </div>

            <div>
                <p class="info"><strong>Nome: </strong><?= $usuarioLogado->nomeusuario; ?></p>
                <p class="info"><strong>CPF: </strong><?= $usuarioLogado->cpf; ?></p>
                <p class="info"><strong>E-mail: </strong><?= $usuarioLogado->email; ?></p>
            <br>
            </div>

            <form id="formLogin" action="editarusuario.php">
                <button type="submit" class="botao botao-login">Editar</button>
            </form>




        </div>
    </section>
</body>
<footer>
    <p>Recalcula</p>
</footer>

</html>