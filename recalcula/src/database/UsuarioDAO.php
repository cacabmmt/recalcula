<?php

require_once __DIR__ . '/DB.php';
require_once __DIR__ . '/../model/Usuario.php';

class UsuarioDAO
{

    public function insert(Usuario $obj)
    {
        // BUG 7 CORRIGIDO: idusuario é AUTO_INCREMENT — não deve ser inserido.
        // Também havia ':' faltando em 'idusuario' nos parâmetros.
        $query = "INSERT INTO usuario (cpf, nomeusuario, email, senha, foto)
                    VALUES (:cpf, :nomeusuario, :email, :senha, :foto)";

        $sql = DB::getInstancia()->prepare($query);
        $parametros = [
            ':cpf'          => $obj->cpf,
            ':nomeusuario'  => $obj->nomeusuario,
            ':email'        => $obj->email,
            ':senha'        => password_hash($obj->senha, PASSWORD_DEFAULT),
            ':foto'         => $obj->foto
        ];

        $sql->execute($parametros);
        return $sql->rowCount() > 0;
    }


    public function update(Usuario $obj)
    {
        // BUG 8 CORRIGIDO: ':idusuario' aparecia tanto no SET quanto no WHERE —
        // PDO não aceita parâmetro nomeado duplicado. Removido do SET (não faz
        // sentido atualizar a chave primária com ela mesma).
        $query = "UPDATE usuario SET 
                    nomeusuario  = :nomeusuario,
                    email        = :email,
                    senha        = :senha,
                    foto         = :foto
                  WHERE idusuario = :idusuario";

        $sql = DB::getInstancia()->prepare($query);
        $parametros = [
            ':idusuario'    => $obj->idusuario,
            ':nomeusuario'  => $obj->nomeusuario,
            ':email'        => $obj->email,
            ':senha'        => password_hash($obj->senha, PASSWORD_DEFAULT),
            ':foto'         => $obj->foto
        ];
        $sql->execute($parametros);
        return $sql->rowCount() > 0;
    }

    public function getById(Usuario $obj): object|false
    {
        $query = 'SELECT idusuario, cpf, nomeusuario, email, foto 
                    FROM usuario WHERE idusuario = :id';
        $sql = DB::getInstancia()->prepare($query);
        $parametros = [':id' => $obj->idusuario];
        $sql->execute($parametros);
        return $sql->fetch();
    }

    public function list(?Usuario $obj = null)
    {
        $query = 'SELECT idusuario, nomeusuario, email, cpf, senha, foto 
                    FROM usuario';

        if ($obj !== null) {
            $query .= ' WHERE idusuario = :idusuario';
            $sql = DB::getInstancia()->prepare($query);
            $parametros = [':idusuario' => $obj->idusuario];
            $sql->execute($parametros);
        } else {
            $sql = DB::getInstancia()->prepare($query);
            $sql->execute();
        }
        return $sql->fetchAll();
    }
}
