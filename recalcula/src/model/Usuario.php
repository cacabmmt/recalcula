<?php

require_once __DIR__.'/../database/DB.php';

class Usuario{
    private $idusuario;
    private $cpf;
    private $nomeusuario;
    private $email;
    private $senha;
    private $foto;

    public function __construct() {} 

    public function __get($name)
    {
        return $this->$name;
    }

    public function __set($name, $value)
    {
        $this->$name = $value;
    }

    public function autenticaUsuario($cpf, $senha): object|false{
        $query ='SELECT idusuario, cpf, senha 
        from usuario 
        where cpf = :cpf';
    $sql = DB::getInstancia()->prepare($query);
    $parametros =['cpf'=>$cpf];
    $sql->execute($parametros);
    $user = $sql->fetch();
    
    if($user && password_verify($senha,$user->senha)){
        return $user;
    }
        return false;
    }

    
}
?>