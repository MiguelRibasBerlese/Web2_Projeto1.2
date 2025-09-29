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
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Sistema de Vestibular</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <div class="container">
        <div class="nav">
            <span>Usuário: <?php echo htmlspecialchars($email); ?></span>
            <a href="logout.php" class="btn btn-secondary">Sair</a>
        </div>
        
        <div class="card">
            <h1>Menu de Navegação</h1>
            
            <div class="menu-opcoes">
                <h2>Etapas da Inscrição</h2>
                <ul>
                    <li>
                        <a href="vestibular_pessoal.php" class="btn">
                            Etapa 1: Dados Pessoais
                            <?php if (isset($inscricao['pessoais'])): ?>
                                <span class="status-ok">✓</span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li>
                        <a href="vestibular_endereco.php" class="btn">
                            Etapa 2: Endereço
                            <?php if (isset($inscricao['endereco'])): ?>
                                <span class="status-ok">✓</span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li>
                        <a href="vestibular_cursos.php" class="btn">
                            Etapa 3: Opções de Curso
                            <?php if (isset($inscricao['cursos'])): ?>
                                <span class="status-ok">✓</span>
                            <?php endif; ?>
                        </a>
                    </li>
                </ul>
                
                <?php if (isset($inscricao['pessoais']) && isset($inscricao['endereco']) && isset($inscricao['cursos'])): ?>
                    <h2>Finalização</h2>
                    <a href="vestibular_resumo.php" class="btn btn-primary">Ver Resumo Completo</a>
                <?php endif; ?>
                
                <h2>Outras Opções</h2>
                <a href="bem_vindo.php" class="btn btn-secondary">Voltar ao Início</a>
                
                <?php if ($inscricao): ?>
                    <a href="delete.php" class="btn btn-danger">Zerar Inscrição</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>