<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

function criarCookieInscricao($email) {
    $dados = [];
    if (isset($_COOKIE['inscricao_vestibular'])) {
        $dados = json_decode($_COOKIE['inscricao_vestibular'], true) ?? [];
    }
    
    if (!isset($dados[$email])) {
        $dados[$email] = [
            'ultima_etapa' => 1
        ];
        
        setcookie('inscricao_vestibular', json_encode($dados), time() + (30 * 24 * 60 * 60), '/');
    }
    
    return $dados[$email];
}

$email = $_SESSION['email'];
$inscricao = criarCookieInscricao($email);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Cookie - Sistema de Vestibular</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <div class="container">
        <div class="nav">
            <span>Usuário: <?php echo htmlspecialchars($email); ?></span>
            <a href="logout.php" class="btn btn-secondary">Sair</a>
        </div>
        
        <div class="card">
            <h1>Cookie de Inscrição Criado</h1>
            <p>Cookie inicializado para o usuário: <?php echo htmlspecialchars($email); ?></p>
            
            <div class="acoes">
                <a href="bem_vindo.php" class="btn btn-primary">Voltar ao Início</a>
                <a href="acessaCookie.php" class="btn btn-secondary">Ver Conteúdo do Cookie</a>
            </div>
        </div>
    </div>
</body>
</html>