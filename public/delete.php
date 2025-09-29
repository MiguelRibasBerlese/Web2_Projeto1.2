<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

setcookie('inscricao_vestibular', '', time() - 3600, '/');

header('Location: bem_vindo.php');
exit;