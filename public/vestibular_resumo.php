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
$inscricao = $dados[$email] ?? [];

if (empty($inscricao) || !isset($inscricao['pessoais']) || !isset($inscricao['endereco']) || !isset($inscricao['cursos'])) {
    header('Location: bem_vindo.php');
    exit;
}

$finalizada = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['finalizar'])) {
    $finalizada = true;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resumo da Inscrição - Sistema de Vestibular</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <div class="container">
        <div class="nav">
            <span>Usuário: <?php echo htmlspecialchars($email); ?></span>
            <a href="menu.php" class="btn btn-secondary">Menu</a>
            <a href="logout.php" class="btn btn-secondary">Sair</a>
        </div>
        
        <div class="card">
            <h1>Resumo da Inscrição de Vestibular</h1>
            
            <?php if ($finalizada): ?>
                <div class="sucesso">
                    <h2>Inscrição Finalizada com Sucesso!</h2>
                    <p>Sua inscrição foi registrada. Aguarde as próximas comunicações.</p>
                </div>
            <?php endif; ?>
            
            <div class="table-wrapper">
                <h2>Dados Pessoais <a href="vestibular_pessoal.php" class="btn btn-small">Editar</a></h2>
                <table class="table">
                    <tr>
                        <td><strong>Nome:</strong></td>
                        <td><?php echo htmlspecialchars($inscricao['pessoais']['nome']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>CPF:</strong></td>
                        <td><?php echo htmlspecialchars($inscricao['pessoais']['cpf']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Data de Nascimento:</strong></td>
                        <td><?php echo htmlspecialchars($inscricao['pessoais']['nascimento']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Telefone:</strong></td>
                        <td><?php echo htmlspecialchars($inscricao['pessoais']['telefone']); ?></td>
                    </tr>
                </table>
            </div>
            
            <div class="table-wrapper">
                <h2>Endereço <a href="vestibular_endereco.php" class="btn btn-small">Editar</a></h2>
                <table class="table">
                    <tr>
                        <td><strong>CEP:</strong></td>
                        <td><?php echo htmlspecialchars($inscricao['endereco']['cep']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Logradouro:</strong></td>
                        <td><?php echo htmlspecialchars($inscricao['endereco']['logradouro']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Número:</strong></td>
                        <td><?php echo htmlspecialchars($inscricao['endereco']['numero']); ?></td>
                    </tr>
                    <?php if (!empty($inscricao['endereco']['complemento'])): ?>
                    <tr>
                        <td><strong>Complemento:</strong></td>
                        <td><?php echo htmlspecialchars($inscricao['endereco']['complemento']); ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                        <td><strong>Bairro:</strong></td>
                        <td><?php echo htmlspecialchars($inscricao['endereco']['bairro']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Cidade:</strong></td>
                        <td><?php echo htmlspecialchars($inscricao['endereco']['cidade']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Estado:</strong></td>
                        <td><?php echo htmlspecialchars($inscricao['endereco']['estado']); ?></td>
                    </tr>
                </table>
            </div>
            
            <div class="table-wrapper">
                <h2>Opções de Curso <a href="vestibular_cursos.php" class="btn btn-small">Editar</a></h2>
                <table class="table">
                    <tr>
                        <td><strong>1ª Opção:</strong></td>
                        <td><?php echo htmlspecialchars($inscricao['cursos']['opcao1']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>2ª Opção:</strong></td>
                        <td><?php echo htmlspecialchars($inscricao['cursos']['opcao2']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>3ª Opção:</strong></td>
                        <td><?php echo htmlspecialchars($inscricao['cursos']['opcao3']); ?></td>
                    </tr>
                </table>
            </div>
            
            <?php if (!$finalizada): ?>
                <div class="form-actions">
                    <a href="bem_vindo.php" class="btn btn-secondary">Voltar ao Início</a>
                    <form method="post" style="display: inline;">
                        <button type="submit" name="finalizar" value="1" class="btn btn-primary">Finalizar Inscrição</button>
                    </form>
                </div>
            <?php else: ?>
                <div class="form-actions">
                    <a href="bem_vindo.php" class="btn btn-primary">Voltar ao Início</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>