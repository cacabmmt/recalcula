<?php
require_once __DIR__ . '/Usuario.php';

abstract class Login{
    public static function criaSessao(int $idusuario){
        if(session_status() === PHP_SESSION_NONE){
            session_start();
        }
        session_regenerate_id(true);
        $_SESSION['status'] = 'logado';
        $_SESSION['idusuario'] = $idusuario;
        header('Location: ../view/calc.php');
        exit;
    }

    public static function verificaLogin($cpf, $senha){
        $user = (new Usuario())->autenticaUsuario($cpf, $senha);

        if($user === false){
            header('Location:../view/login.php?erro=credenciais');
            exit;
        }
        self::criaSessao($user->idusuario);
    }

    public static function verificaSessao(){
        if(session_status() === PHP_SESSION_NONE){
            session_start();
        }
        if($_SESSION['status']!=='logado'||empty($_SESSION['status'])){
            header('Location: ../view/login.php?erro=sessao');
            exit;
        }

        return true;
    }

    public static function deslogar(){
       if(session_status() === PHP_SESSION_NONE){
        session_start();
       } 
       session_destroy();
    }

    public static function verificaAdmin(){
        if(empty($_SESSION['idtipo_usuario']) ||
            $_SESSION['idtipo_usuario'] !== 1){
                header('Location: ../view/principal.php?erro=acesso');
                exit;
            }
    }
    
}