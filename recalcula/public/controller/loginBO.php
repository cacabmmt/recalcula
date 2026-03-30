<?php

require_once __DIR__.'/../../src/model/Login.php'; 

if(isset($_POST['cpf'], $_POST['senha'])&& $_SERVER['REQUEST_METHOD'] === 'POST'){
    $t_cpf = $_POST['cpf'];
    $t_senha = $_POST['senha'];

    if($t_cpf === '' || $t_senha === ''){
        header('Location: ../view/login.php?erro=campos');
        exit;
    }

    Login::verificaLogin($t_cpf, $t_senha);
}