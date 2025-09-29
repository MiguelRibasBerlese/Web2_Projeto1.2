<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$email = $_SESSION['email'];
$cookieData = null;

if (isset($_COOKIE['inscricao_vestibular'])) {
    $cookieData = json_decode($_COOKIE['inscricao_vestibular'], true);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acessar Cookie - Sistema de Vestibular</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <div class="container">
        <div class="nav">
            <span>Usuário: <?php echo htmlspecialchars($email); ?></span>
            <a href="logout.php" class="btn btn-secondary">Sair</a>
        </div>
        
        <div class="card">
            <h1>Conteúdo do Cookie de Inscrição</h1>
            
            <?php if ($cookieData): ?>
                <h2>Dados do Cookie (JSON):</h2>
                <pre class="cookie-debug"><?php echo json_encode($cookieData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); ?></pre>
                
                <?php if (isset($cookieData[$email])): ?>
                    <h2>Seus Dados:</h2>
                    <pre class="cookie-debug"><?php echo json_encode($cookieData[$email], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); ?></pre>
                <?php else: ?>
                    <p>Nenhum dado encontrado para seu usuário.</p>
                <?php endif; ?>
            <?php else: ?>
                <p>Nenhum cookie de inscrição encontrado.</p>
            <?php endif; ?>
            
            <div class="acoes">
                <a href="bem_vindo.php" class="btn btn-primary">Voltar ao Início</a>
                <a href="criaCookie.php" class="btn btn-secondary">Criar Cookie</a>
            </div>
        </div>
    </div>
</body>
</html>