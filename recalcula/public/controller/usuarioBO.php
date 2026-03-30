<?php

require_once __DIR__ .'/../../src/model/Login.php';
require_once __DIR__ .'/../../src/model/Usuario.php';
require_once __DIR__ .'/../../src/database/UsuarioDAO.php';

// BUG 1 CORRIGIDO: faltava ')' antes do '{' e fechamento da função header()
if (!isset($_POST['acao'])) {
    header("Location: ../view/editarusuario.php?erro=salvar");
    exit;
}

$acao = $_POST['acao'] ?? 'cadastrar';

$dao = new UsuarioDAO();

if ($acao === 'editar') {

    $id        = $_POST['idusuario'];
    $email     = trim($_POST['email'] ?? '');
    $senha     = trim($_POST['senha'] ?? '');

    $caminhoFoto = null;

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $nomeArquivo    = uniqid('foto') . '_' . $_FILES['foto']['name'];
        $destinoArquivo = __DIR__ . '/../uploads/usuarios/' . $nomeArquivo;

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $destinoArquivo)) {
            $caminhoFoto = 'uploads/usuarios/' . $nomeArquivo;
        }
    }

    // BUG 4 CORRIGIDO: montando o objeto Usuario antes de passar para o DAO
    $user = new Usuario();
    $user->idusuario    = $id;
    $user->email        = $email;
    $user->senha        = $senha;
    $user->foto         = $caminhoFoto;

    if ($dao->update($user)) {
        header("Location: ../view/editarusuario.php?msg=editado");
    } else {
        header("Location: ../view/editarusuario.php?erro=salvar");
    }

    exit;

// BUG 3 CORRIGIDO: era 'acao' sem o '$'
} elseif ($acao === 'cadastrar') {

    $nomeusuario  = trim($_POST['nomeusuario'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $cpf          = trim($_POST['cpf'] ?? '');
    $senha        = trim($_POST['senha'] ?? '');

    if ($cpf === '' || $senha === '') {
        header('Location: ../view/cadastro.php?erro=campos');
        exit;
    }

    $caminhoFoto = null;

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $nomeArquivo    = uniqid('foto') . '_' . $_FILES['foto']['name'];
        $destinoArquivo = __DIR__ . '/../uploads/usuarios/' . $nomeArquivo;

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $destinoArquivo)) {
            $caminhoFoto = 'uploads/usuarios/' . $nomeArquivo;
        }
    }

    $user = new Usuario();
    $user->cpf          = $cpf;
    $user->nomeusuario  = $nomeusuario;
    $user->email        = $email;
    $user->senha        = $senha;
    $user->foto         = $caminhoFoto;

    if ($dao->insert($user)) {
        header('Location: ../view/login.php?msg=cadastrado');
    } else {
        header('Location: ../view/cadastro.php?erro=salvar');
    }

    exit;
}
