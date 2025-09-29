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
    $cep = trim($_POST['cep'] ?? '');
    $logradouro = trim($_POST['logradouro'] ?? '');
    $numero = trim($_POST['numero'] ?? '');
    $complemento = trim($_POST['complemento'] ?? '');
    $bairro = trim($_POST['bairro'] ?? '');
    $cidade = trim($_POST['cidade'] ?? '');
    $estado = trim($_POST['estado'] ?? '');
    
    if (empty($cep) || empty($logradouro) || empty($numero) || empty($bairro) || empty($cidade) || empty($estado)) {
        $erro = 'Todos os campos são obrigatórios, exceto complemento.';
    } else {
        $inscricao['endereco'] = [
            'cep' => $cep,
            'logradouro' => $logradouro,
            'numero' => $numero,
            'complemento' => $complemento,
            'bairro' => $bairro,
            'cidade' => $cidade,
            'estado' => $estado
        ];
        $inscricao['ultima_etapa'] = 3;
        
        $dados[$email] = $inscricao;
        salvarCookieInscricao($dados);
        
        header('Location: vestibular_cursos.php');
        exit;
    }
}

$dadosEndereco = $inscricao['endereco'] ?? [];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Endereço - Sistema de Vestibular</title>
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
            <h1>Etapa 2: Endereço</h1>
            
            <?php if (isset($erro)): ?>
                <div class="erro"><?php echo htmlspecialchars($erro); ?></div>
            <?php endif; ?>
            
            <form method="post">
                <div class="form-group">
                    <label for="cep">CEP:</label>
                    <input type="text" id="cep" name="cep" value="<?php echo htmlspecialchars($dadosEndereco['cep'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="logradouro">Logradouro:</label>
                    <input type="text" id="logradouro" name="logradouro" value="<?php echo htmlspecialchars($dadosEndereco['logradouro'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="numero">Número:</label>
                    <input type="text" id="numero" name="numero" value="<?php echo htmlspecialchars($dadosEndereco['numero'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="complemento">Complemento:</label>
                    <input type="text" id="complemento" name="complemento" value="<?php echo htmlspecialchars($dadosEndereco['complemento'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="bairro">Bairro:</label>
                    <input type="text" id="bairro" name="bairro" value="<?php echo htmlspecialchars($dadosEndereco['bairro'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="cidade">Cidade:</label>
                    <input type="text" id="cidade" name="cidade" value="<?php echo htmlspecialchars($dadosEndereco['cidade'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="estado">Estado:</label>
                    <select id="estado" name="estado" required>
                        <option value="">Selecione...</option>
                        <option value="AC" <?php echo ($dadosEndereco['estado'] ?? '') === 'AC' ? 'selected' : ''; ?>>Acre</option>
                        <option value="AL" <?php echo ($dadosEndereco['estado'] ?? '') === 'AL' ? 'selected' : ''; ?>>Alagoas</option>
                        <option value="AP" <?php echo ($dadosEndereco['estado'] ?? '') === 'AP' ? 'selected' : ''; ?>>Amapá</option>
                        <option value="AM" <?php echo ($dadosEndereco['estado'] ?? '') === 'AM' ? 'selected' : ''; ?>>Amazonas</option>
                        <option value="BA" <?php echo ($dadosEndereco['estado'] ?? '') === 'BA' ? 'selected' : ''; ?>>Bahia</option>
                        <option value="CE" <?php echo ($dadosEndereco['estado'] ?? '') === 'CE' ? 'selected' : ''; ?>>Ceará</option>
                        <option value="DF" <?php echo ($dadosEndereco['estado'] ?? '') === 'DF' ? 'selected' : ''; ?>>Distrito Federal</option>
                        <option value="ES" <?php echo ($dadosEndereco['estado'] ?? '') === 'ES' ? 'selected' : ''; ?>>Espírito Santo</option>
                        <option value="GO" <?php echo ($dadosEndereco['estado'] ?? '') === 'GO' ? 'selected' : ''; ?>>Goiás</option>
                        <option value="MA" <?php echo ($dadosEndereco['estado'] ?? '') === 'MA' ? 'selected' : ''; ?>>Maranhão</option>
                        <option value="MT" <?php echo ($dadosEndereco['estado'] ?? '') === 'MT' ? 'selected' : ''; ?>>Mato Grosso</option>
                        <option value="MS" <?php echo ($dadosEndereco['estado'] ?? '') === 'MS' ? 'selected' : ''; ?>>Mato Grosso do Sul</option>
                        <option value="MG" <?php echo ($dadosEndereco['estado'] ?? '') === 'MG' ? 'selected' : ''; ?>>Minas Gerais</option>
                        <option value="PA" <?php echo ($dadosEndereco['estado'] ?? '') === 'PA' ? 'selected' : ''; ?>>Pará</option>
                        <option value="PB" <?php echo ($dadosEndereco['estado'] ?? '') === 'PB' ? 'selected' : ''; ?>>Paraíba</option>
                        <option value="PR" <?php echo ($dadosEndereco['estado'] ?? '') === 'PR' ? 'selected' : ''; ?>>Paraná</option>
                        <option value="PE" <?php echo ($dadosEndereco['estado'] ?? '') === 'PE' ? 'selected' : ''; ?>>Pernambuco</option>
                        <option value="PI" <?php echo ($dadosEndereco['estado'] ?? '') === 'PI' ? 'selected' : ''; ?>>Piauí</option>
                        <option value="RJ" <?php echo ($dadosEndereco['estado'] ?? '') === 'RJ' ? 'selected' : ''; ?>>Rio de Janeiro</option>
                        <option value="RN" <?php echo ($dadosEndereco['estado'] ?? '') === 'RN' ? 'selected' : ''; ?>>Rio Grande do Norte</option>
                        <option value="RS" <?php echo ($dadosEndereco['estado'] ?? '') === 'RS' ? 'selected' : ''; ?>>Rio Grande do Sul</option>
                        <option value="RO" <?php echo ($dadosEndereco['estado'] ?? '') === 'RO' ? 'selected' : ''; ?>>Rondônia</option>
                        <option value="RR" <?php echo ($dadosEndereco['estado'] ?? '') === 'RR' ? 'selected' : ''; ?>>Roraima</option>
                        <option value="SC" <?php echo ($dadosEndereco['estado'] ?? '') === 'SC' ? 'selected' : ''; ?>>Santa Catarina</option>
                        <option value="SP" <?php echo ($dadosEndereco['estado'] ?? '') === 'SP' ? 'selected' : ''; ?>>São Paulo</option>
                        <option value="SE" <?php echo ($dadosEndereco['estado'] ?? '') === 'SE' ? 'selected' : ''; ?>>Sergipe</option>
                        <option value="TO" <?php echo ($dadosEndereco['estado'] ?? '') === 'TO' ? 'selected' : ''; ?>>Tocantins</option>
                    </select>
                </div>
                
                <div class="form-actions">
                    <a href="vestibular_pessoal.php" class="btn btn-secondary">Voltar</a>
                    <button type="submit" class="btn btn-primary">Salvar e Avançar</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>