<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

function lerCookieInscricao() {
    if (isset($_COOKIE['inscricao_vestibular'])) {
        return json_decode($_COOKIE['inscricao_vestibular'], true) ?? [];
    }
    return [];
}

$email = $_SESSION['email'];
$dados = lerCookieInscricao();
$inscricao = $dados[$email] ?? null;

$etapa_atual = 1;
$status_inscricao = 'Não iniciada';

if ($inscricao) {
    $etapa_atual = $inscricao['ultima_etapa'] ?? 1;
    
    if (isset($inscricao['pessoais']) && isset($inscricao['endereco']) && isset($inscricao['cursos'])) {
        $status_inscricao = 'Completa';
        $etapa_atual = 'resumo';
    } else {
        $status_inscricao = 'Em andamento';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bem-vindo - Sistema de Vestibular</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <div class="container">
        <div class="nav">
            <span>Usuário: <?php echo htmlspecialchars($email); ?></span>
            <a href="logout.php" class="btn btn-secondary">Sair</a>
        </div>
        
        <div class="card">
            <h1>Bem-vindo ao Sistema de Vestibular</h1>
            <h2>Status da Inscrição: <?php echo $status_inscricao; ?></h2>
            
            <div class="acoes">
                <?php if ($status_inscricao === 'Não iniciada'): ?>
                    <a href="vestibular_pessoal.php" class="btn btn-primary">Iniciar Inscrição</a>
                <?php elseif ($status_inscricao === 'Em andamento'): ?>
                    <?php if ($etapa_atual == 1): ?>
                        <a href="vestibular_pessoal.php" class="btn btn-primary">Continuar - Dados Pessoais</a>
                    <?php elseif ($etapa_atual == 2): ?>
                        <a href="vestibular_endereco.php" class="btn btn-primary">Continuar - Endereço</a>
                    <?php elseif ($etapa_atual == 3): ?>
                        <a href="vestibular_cursos.php" class="btn btn-primary">Continuar - Opções de Curso</a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="vestibular_resumo.php" class="btn btn-primary">Ver Resumo da Inscrição</a>
                <?php endif; ?>
                
                <a href="menu.php" class="btn btn-secondary">Menu de Navegação</a>
                
                <?php if ($inscricao): ?>
                    <a href="delete.php" class="btn btn-danger">Zerar Inscrição</a>
                <?php endif; ?>
            </div>
            
            <?php if ($inscricao): ?>
                <div class="progresso">
                    <h3>Editar Seções</h3>
                    <ul>
                        <li><a href="vestibular_pessoal.php">Editar Dados Pessoais</a></li>
                        <li><a href="vestibular_endereco.php">Editar Endereço</a></li>
                        <li><a href="vestibular_cursos.php">Editar Opções de Curso</a></li>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>