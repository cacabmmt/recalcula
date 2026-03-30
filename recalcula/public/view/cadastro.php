<?php

require_once __DIR__.'/../../src/database/UsuarioDAO.php';

$textoMensagem = '';
$textoErro = '';

if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'cadastrado') {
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
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../view/css/estilo.css" rel="stylesheet">
    <title>Cadastro - Recalcula</title>
</head>

<body>
    <header>
        <h1 class="logo">
            <nav><a href="index.php">Recalcula</a></nav>
        </h1>
        <nav>
            <a href="index.php">Início</a>
        </nav>
    </header>

    <section id="login" class="login">


        <div class="caixa-login">
            <h2>Registre-se no Recalcula!</h2>
            <p>Informe seus dados</p>
            <form id="formLogin" action="../controller/usuarioBO.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="acao" value="cadastrar">
                <div class="grupo-input">
                    <label>Nome completo:</label>
                    <input type="text" id="text" name="nomeusuario" placeholder="Digite seu nome" required>
                </div>
                <div class="grupo-input">
                    <label>E-mail:</label>
                    <input type="email" id="email" name="email" placeholder="email@dominio.com" required>
                </div>
                <div class="grupo-input">
                    <label>CPF:</label>
                    <input type="text" id="text" name="cpf" placeholder="Digite o seu CPF" minlength="11" required>
                </div>

                <div class="grupo-input">
                <label for="foto">Foto de perfil: <span style="font-weight: 400; text-transform: none; letter-spacing: 0;">(opcional, JPG, PNG, WEBP · máx 2 MB)</span></label>
                    <input type="file" id="foto" name="foto" class="campo-arquivo" accept="image/jpeg,image/png,image/gif,image/webp">
                </div>

        
                <div class="grupo-input">
                    <label>Senha:</label>
                    <input type="password" id="Senha" name="senha" placeholder="Digite sua senha" autocomplete="new-passoword" minlength="5" required>
                </div>
                
                <dl class="cadas">

                    <dt><a href="login.php">Já possuo uma conta</a></dt>
                </dl>

                <button type="submit" class="botao botao-login">Entrar</button>
            </form>
        </div>
    </section>
</body>
<footer>
    <p>Recalcula</p>
</footer>

</html>