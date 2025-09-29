<?php
session_start();
require '../config/users.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['user'] ?? '');
    $senha = trim($_POST['senha'] ?? '');
    
    if (empty($user) || empty($senha)) {
        header('Location: login.php?erro=campos_vazios');
        exit;
    }
    
    if (isset($USERS[$user])) {
        if (password_verify($senha, $USERS[$user])) {
            $user_id = $user === 'joao@example.com' ? 1 : 2;
            $_SESSION['user_id'] = $user_id;
            $_SESSION['email'] = $user;
            
            header('Location: bem_vindo.php');
            exit;
        } else {
            header('Location: login.php?erro=senha_incorreta');
            exit;
        }
    } else {
        header('Location: login.php?erro=usuario_nao_encontrado');
        exit;
    }
} else {
    header('Location: login.php?erro=metodo_incorreto');
    exit;
}