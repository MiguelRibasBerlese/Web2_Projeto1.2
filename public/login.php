<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema de Vestibular</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>Sistema de Inscrição de Vestibular</h1>
            <h2>Acesso ao Sistema</h2>
            
            <?php 
            if(isset($_GET['erro'])) {
                $erro = $_GET['erro'];
                echo '<div class="erro">';
                switch($erro) {
                    case 'campos_vazios':
                        echo 'Por favor, preencha todos os campos.';
                        break;
                    case 'usuario_nao_encontrado':
                        echo 'Usuário não encontrado.';
                        break;
                    case 'senha_incorreta':
                        echo 'Senha incorreta.';
                        break;
                    case 'metodo_incorreto':
                        echo 'Método de acesso incorreto.';
                        break;
                    default:
                        echo 'Credenciais inválidas. Tente novamente.';
                }
                echo '</div>';
            }
            ?>
            
            <form action="logar.php" method="post">
                <div class="form-group">
                    <label for="user">E-mail:</label>
                    <input type="email" id="user" name="user" required>
                </div>
                
                <div class="form-group">
                    <label for="senha">Senha:</label>
                    <input type="password" id="senha" name="senha" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Entrar</button>
            </form>
            
            <div class="usuarios-teste">
                <h3>Usuários para Teste</h3>
                <p><strong>E-mail:</strong> joao@example.com | <strong>Senha:</strong> 123456</p>
                <p><strong>E-mail:</strong> maria@example.com | <strong>Senha:</strong> 123456</p>
            </div>
        </div>
    </div>
</body>
</html>