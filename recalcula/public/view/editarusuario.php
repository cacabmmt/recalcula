<?php

require_once __DIR__ . '/../../src/database/UsuarioDAO.php';
require_once __DIR__ . '/../../src/model/Login.php';
// BUG 6 CORRIGIDO: faltava o require de Usuario.php
require_once __DIR__ . '/../../src/model/Usuario.php';

Login::verificaSessao();

$objUsuario = new Usuario();
$objUsuario->idusuario = intval($_SESSION['idusuario']);

$usuarioDAO  = new UsuarioDAO();
$usuarioLogado = $usuarioDAO->getById($objUsuario);

$textoMensagem = '';
$textoErro     = '';

if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'editado') {
        $textoMensagem = 'Dados alterados com sucesso.';
    } elseif ($_GET['msg'] === 'cadastrado') {
        $textoMensagem = 'Cadastro realizado com sucesso.';
    }
}

if (isset($_GET['erro'])) {
    switch ($_GET['erro']) {
        case 'campos':
            $textoErro = 'Preencha todos os campos adequadamente';
            break;
        case 'salvar':
            $textoErro = 'Problemas ao salvar o usuário';
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../view/css/estilo.css" rel="stylesheet">
    <title>Editar usuário - Recalcula</title>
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
            <h2>Edite seus dados ✏️</h2>
            <p>Informe somente o que quiser alterar</p>
            <form id="formLogin" action="../controller/usuarioBO.php" method="post" enctype="multipart/form-data">

                <!-- BUG 5 CORRIGIDO: era um único input com dois value="". Agora são dois inputs separados.
                     $idusuario não existia nesse escopo — o correto é $usuarioLogado->idusuario -->
                <input type="hidden" name="acao" value="editar">
                <input type="hidden" name="idusuario" value="<?= intval($usuarioLogado->idusuario) ?>">

                <div class="grupo-input">
                    <label>E-mail:</label>
                    <input type="email" id="email" name="email"
                        placeholder="email@dominio.com"
                        value="<?= htmlspecialchars($usuarioLogado->email ?? '') ?>">
                </div>

                <div class="grupo-input">
                    <label for="foto">Foto de perfil:
                        <span style="font-weight:400;text-transform:none;letter-spacing:0;">
                            (opcional, JPG, PNG, WEBP · máx 2 MB)
                        </span>
                    </label>
                    <input type="file" id="foto" name="foto" class="campo-arquivo"
                        accept="image/jpeg,image/png,image/gif,image/webp">
                </div>


                <div class="grupo-input">
                    <label>Senha:</label>
                    <input type="password" id="senha" name="senha"
                        placeholder="Digite sua senha"
                        autocomplete="new-password" minlength="5">
                </div>

                <button type="submit" class="botao botao-login">Salvar</button>
                <br><br>
                <?php if ($textoMensagem): ?>
                    <p class="msg-sucesso"><?= htmlspecialchars($textoMensagem) ?></p>
                <?php endif; ?>
                <?php if ($textoErro): ?>
                    <p class="msg-erro"><?= htmlspecialchars($textoErro) ?></p>
                <?php endif; ?>
            </form>
        </div>
    </section>
</body>
<footer>
    <p>Recalcula</p>
</footer>

</html>