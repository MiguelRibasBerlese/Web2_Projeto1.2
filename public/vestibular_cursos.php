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
    $opcao1 = trim($_POST['opcao1'] ?? '');
    $opcao2 = trim($_POST['opcao2'] ?? '');
    $opcao3 = trim($_POST['opcao3'] ?? '');
    
    if (empty($opcao1) || empty($opcao2) || empty($opcao3)) {
        $erro = 'Todas as três opções de curso são obrigatórias.';
    } else {
        $inscricao['cursos'] = [
            'opcao1' => $opcao1,
            'opcao2' => $opcao2,
            'opcao3' => $opcao3
        ];
        $inscricao['ultima_etapa'] = 'resumo';
        
        $dados[$email] = $inscricao;
        salvarCookieInscricao($dados);
        
        header('Location: vestibular_resumo.php');
        exit;
    }
}

$dadosCursos = $inscricao['cursos'] ?? [];

$cursosDisponiveis = [
    'Administração',
    'Ciência da Computação',
    'Direito',
    'Enfermagem',
    'Engenharia Civil',
    'Engenharia de Software',
    'Medicina',
    'Odontologia',
    'Pedagogia',
    'Psicologia'
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Opções de Curso - Sistema de Vestibular</title>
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
            <h1>Etapa 3: Opções de Curso</h1>
            <p>Escolha três cursos em ordem de preferência:</p>
            
            <?php if (isset($erro)): ?>
                <div class="erro"><?php echo htmlspecialchars($erro); ?></div>
            <?php endif; ?>
            
            <form method="post">
                <div class="form-group">
                    <label for="opcao1">1ª Opção:</label>
                    <select id="opcao1" name="opcao1" required>
                        <option value="">Selecione um curso...</option>
                        <?php foreach ($cursosDisponiveis as $curso): ?>
                            <option value="<?php echo htmlspecialchars($curso); ?>" <?php echo ($dadosCursos['opcao1'] ?? '') === $curso ? 'selected' : ''; ?>><?php echo htmlspecialchars($curso); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="opcao2">2ª Opção:</label>
                    <select id="opcao2" name="opcao2" required>
                        <option value="">Selecione um curso...</option>
                        <?php foreach ($cursosDisponiveis as $curso): ?>
                            <option value="<?php echo htmlspecialchars($curso); ?>" <?php echo ($dadosCursos['opcao2'] ?? '') === $curso ? 'selected' : ''; ?>><?php echo htmlspecialchars($curso); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="opcao3">3ª Opção:</label>
                    <select id="opcao3" name="opcao3" required>
                        <option value="">Selecione um curso...</option>
                        <?php foreach ($cursosDisponiveis as $curso): ?>
                            <option value="<?php echo htmlspecialchars($curso); ?>" <?php echo ($dadosCursos['opcao3'] ?? '') === $curso ? 'selected' : ''; ?>><?php echo htmlspecialchars($curso); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-actions">
                    <a href="vestibular_endereco.php" class="btn btn-secondary">Voltar</a>
                    <button type="submit" class="btn btn-primary">Salvar e Finalizar</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>