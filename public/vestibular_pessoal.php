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

function salvarCookieInscricao($dados) {
    setcookie('inscricao_vestibular', json_encode($dados), time() + (30 * 24 * 60 * 60), '/');
}

$email = $_SESSION['email'];
$dados = lerCookieInscricao();
$inscricao = $dados[$email] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $cpf = trim($_POST['cpf'] ?? '');
    $nascimento = trim($_POST['nascimento'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    
    if (empty($nome) || empty($cpf) || empty($nascimento) || empty($telefone)) {
        $erro = 'Todos os campos são obrigatórios.';
    } else {
        $inscricao['pessoais'] = [
            'nome' => $nome,
            'cpf' => $cpf,
            'nascimento' => $nascimento,
            'telefone' => $telefone
        ];
        $inscricao['ultima_etapa'] = 2;
        
        $dados[$email] = $inscricao;
        salvarCookieInscricao($dados);
        
        header('Location: vestibular_endereco.php');
        exit;
    }
}

$dadosPessoais = $inscricao['pessoais'] ?? [];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dados Pessoais - Sistema de Vestibular</title>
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
            <h1>Etapa 1: Dados Pessoais</h1>
            
            <?php if (isset($erro)): ?>
                <div class="erro"><?php echo htmlspecialchars($erro); ?></div>
            <?php endif; ?>
            
            <form method="post">
                <div class="form-group">
                    <label for="nome">Nome Completo:</label>
                    <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($dadosPessoais['nome'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="cpf">CPF:</label>
                    <input type="text" id="cpf" name="cpf" value="<?php echo htmlspecialchars($dadosPessoais['cpf'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="nascimento">Data de Nascimento:</label>
                    <input type="date" id="nascimento" name="nascimento" value="<?php echo htmlspecialchars($dadosPessoais['nascimento'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="telefone">Telefone:</label>
                    <input type="tel" id="telefone" name="telefone" value="<?php echo htmlspecialchars($dadosPessoais['telefone'] ?? ''); ?>" required>
                </div>
                
                <div class="form-actions">
                    <a href="bem_vindo.php" class="btn btn-secondary">Voltar</a>
                    <button type="submit" class="btn btn-primary">Salvar e Avançar</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>