<?php

require_once __DIR__ .'/../../src/model/Login.php';

$textoErro = '';
if(isset($_GET['erro'])){
    $t_erro = $_GET['erro'];
    switch ($t_erro) {
        case 'campos':
            $textoErro = 'Existem campos não preenchidos.';
            break;
        case 'credenciais':
            $textoErro = 'Usuario ou senha inválidos.';
            break;
        case 'sessao':
            $textoErro = 'Sessão expirada. Logue novamente';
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
    <title>Login - Recalcula</title>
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
            <h2>Seja bem-vindo de volta!</h2>
            <p>Faça o seu login</p>
            <form id="formLogin" action="../controller/loginBO.php" method="post">
                <div class="grupo-input">
                    <label>CPF:</label>
                    <input type="cpf" id="cpf" name="cpf" placeholder="Digite o seu CPF" minlength="11" required>
                </div>
                <div class="grupo-input">
                    <label>Senha:</label>
                    <input type="password" id="Senha" name="senha" placeholder="Digite sua senha" minlength="5" required>
                </div>
                <dl class="cadas">
                    <dt><a href="cadastro.php">Ainda não possuo uma conta</a></dt>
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