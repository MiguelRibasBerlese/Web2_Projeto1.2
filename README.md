# Sistema de Inscrição de Vestibular

## Descrição do Projeto

Sistema web para inscrição de vestibular desenvolvido em PHP procedural, HTML e CSS. O sistema utiliza autenticação por sessão e persistência de dados via cookie JSON, permitindo que candidatos preencham seus dados em três etapas sequenciais.

## Como Rodar no XAMPP

### Pré-requisitos
- XAMPP instalado (Apache + PHP)
- Navegador web moderno

### Instalação
1. Projeto localizado em `C:\xampp\htdocs\Projeto1.2_Web2\`
2. Inicie o Apache no painel de controle do XAMPP
3. Acesse no navegador: `http://localhost/Projeto1.2_Web2/public/login.php`

### Usuários para Teste
- **E-mail:** joao@example.com | **Senha:** 123456
- **E-mail:** maria@example.com | **Senha:** 123456

## Fluxo do Sistema

### 1. Autenticação
- Usuário acessa `login.php`
- Credenciais são validadas em `logar.php` contra `config/users.php`
- Senhas são armazenadas com hash bcrypt
- Sessão é iniciada com `$_SESSION['user_id']` e `$_SESSION['email']`
- Redirecionamento para `bem_vindo.php`

### 2. Etapas da Inscrição
**Etapa 1 - Dados Pessoais (`vestibular_pessoal.php`):**
- Nome completo, CPF, data de nascimento, telefone
- Validação de campos obrigatórios
- Salvamento no cookie JSON

**Etapa 2 - Endereço (`vestibular_endereco.php`):**
- CEP, logradouro, número, complemento (opcional), bairro, cidade, estado
- Select com todos os estados brasileiros
- Validação de campos obrigatórios exceto complemento

**Etapa 3 - Opções de Curso (`vestibular_cursos.php`):**
- Três opções de curso em ordem de preferência
- Select com cursos pré-definidos
- Validação de preenchimento das três opções

### 3. Resumo e Finalização
- `vestibular_resumo.php` exibe todos os dados em tabelas organizadas
- Links "Editar" para cada seção permitem alterações
- Botão "Finalizar Inscrição" confirma o processo

## Persistência via Cookie

### Estrutura do Cookie
- **Nome:** `inscricao_vestibular`
- **Formato:** JSON
- **Expiração:** 30 dias
- **Path:** `/` (toda a aplicação)

### Formato dos Dados
```json
{
  "email_do_usuario": {
    "pessoais": {
      "nome": "Nome Completo",
      "cpf": "000.000.000-00",
      "nascimento": "1990-01-01",
      "telefone": "(11) 99999-9999"
    },
    "endereco": {
      "cep": "00000-000",
      "logradouro": "Rua Exemplo",
      "numero": "123",
      "complemento": "Apto 1",
      "bairro": "Centro",
      "cidade": "São Paulo",
      "estado": "SP"
    },
    "cursos": {
      "opcao1": "Ciência da Computação",
      "opcao2": "Engenharia de Software",
      "opcao3": "Administração"
    },
    "ultima_etapa": "resumo"
  }
}
```

### Funcionalidades do Cookie
- **Pré-preenchimento:** Dados são carregados automaticamente ao acessar formulários
- **Persistência no logout:** Cookie não é apagado ao sair do sistema
- **Múltiplos usuários:** Cada e-mail tem sua própria chave no JSON
- **Backup automático:** Dados são salvos a cada etapa completada

## Arquivos e Responsabilidades

### Autenticação
**`config/users.php`:**
- Array associativo com e-mails e hashes de senhas
- Utiliza `password_hash()` com algoritmo bcrypt
- Senhas: 123456 para ambos os usuários de teste

**`public/login.php`:**
- Formulário de login com campos e-mail e senha
- Action aponta para `logar.php` via POST
- Exibe usuários de teste para facilitar acesso
- Inclui CSS para estilização

**`public/logar.php`:**
- Inicia sessão com `session_start()`
- Sanitiza dados recebidos via `trim()`
- Valida credenciais com `password_verify()`
- Define `$_SESSION['user_id']` (1 ou 2) e `$_SESSION['email']`
- Redireciona para `bem_vindo.php` ou volta ao login com erro

**`public/logout.php`:**
- Destroi sessão com `session_destroy()`
- NÃO apaga cookie de inscrição
- Redireciona para `login.html`

### Páginas Principais
**`public/bem_vindo.php`:**
- Página inicial pós-login
- Lê cookie para determinar status da inscrição
- Exibe botões para iniciar/continuar inscrição
- Links para edição de seções já preenchidas
- Proteção de rota: verifica `$_SESSION['user_id']`

**`public/menu.php`:**
- Hub de navegação entre etapas
- Mostra progresso visual com checkmarks (✓)
- Links diretos para todas as etapas
- Acesso ao resumo quando inscrição completa

### Etapas do Vestibular
**`public/vestibular_pessoal.php`:**
- Formulário da primeira etapa
- Função `lerCookieInscricao()` carrega dados existentes
- Função `salvarCookieInscricao()` persiste dados
- Pré-preenchimento dos campos se dados existirem
- Validação server-side de campos obrigatórios
- Atualiza `ultima_etapa` para 2 e redireciona

**`public/vestibular_endereco.php`:**
- Formulário da segunda etapa
- Select com todos os estados brasileiros
- Campo complemento é opcional
- Mesma estrutura de persistência da etapa anterior
- Atualiza `ultima_etapa` para 3

**`public/vestibular_cursos.php`:**
- Formulário da terceira etapa
- Array `$cursosDisponiveis` com opções predefinidas
- Três selects para ordem de preferência
- Atualiza `ultima_etapa` para "resumo"
- Redireciona para página de resumo

**`public/vestibular_resumo.php`:**
- Exibe todos os dados em formato de tabela
- Links "Editar" ao lado de cada seção
- Botão "Finalizar Inscrição" confirma processo
- Proteção: redireciona se dados incompletos

### Utilitários de Cookie
**`public/criaCookie.php`:**
- Função didática para inicializar cookie vazio
- Útil para debug e demonstração
- Cria estrutura base se não existir

**`public/acessaCookie.php`:**
- Visualizador do conteúdo JSON do cookie
- Exibe dados formatados para debug
- Mostra tanto cookie completo quanto dados do usuário atual

**`public/delete.php`:**
- Expira cookie de inscrição
- Usa `setcookie()` com timestamp passado
- Redireciona para `bem_vindo.php`

**`public/formulario.php`:**
- Compatibilidade com estrutura das aulas
- Redirecionamento simples para `vestibular_pessoal.php`
- Mantém convenções de nomenclatura

### Estilização
**`public/assets/styles.css`:**
- Reset CSS básico com box-sizing
- Variáveis de cor: background #f6f7fb, texto #111
- Container centralizado max-width 800px
- Cards com border-radius 8px e sombra sutil
- Formulários com .form-group e inputs 100% width
- Botões com classes .btn, .btn-primary, .btn-secondary, .btn-danger
- Tabelas com .table-wrapper e .table
- Navegação .nav com flexbox
- Media query para responsividade até 600px
- Estados de foco com bordas azuis e sombra

## Segurança e Proteção

### Proteção de Rotas
Todas as páginas do fluxo iniciam com:
```php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}
```

### Sanitização de Dados
- Uso de `trim()` em todos os inputs recebidos
- `htmlspecialchars()` para output de dados
- Validação de campos obrigatórios server-side

### Gerenciamento de Sessão
- Sessões PHP nativas com `session_start()`
- Variáveis de sessão: `user_id` e `email`
- `session_destroy()` no logout

## Limitações e Próximos Passos

### Limitações Atuais
- Sem banco de dados (dados apenas em cookie)
- Sem validação de CPF real
- Sem upload de documentos
- Sem envio de e-mail de confirmação
- Sem validação de CEP via API
- Cursos limitados a lista predefinida

### Melhorias Futuras
- Integração com banco de dados MySQL
- Validação de documentos
- API de CEP para preenchimento automático
- Sistema de pagamento de taxa
- Geração de boleto
- Painel administrativo
- Relatórios de inscrições
- Backup automático de dados

## Personalização

### Alterando Cores
No arquivo `assets/styles.css`, modifique as variáveis:
- Background geral: `background-color: #f6f7fb`
- Botão primário: `.btn-primary { background-color: #007bff }`
- Texto principal: `color: #111`

### Adicionando Cursos
No arquivo `vestibular_cursos.php`, edite o array:
```php
$cursosDisponiveis = [
    'Novo Curso',
    // ... outros cursos
];
```

### Modificando Expiração do Cookie
Altere o tempo em todas as funções `setcookie()`:
```php
time() + (30 * 24 * 60 * 60) // 30 dias
```

## Estrutura de Arquivos Final

```
/vestibular
  /public
    login.php              # Formulário de login
    logar.php              # Processamento de login
    logout.php             # Encerramento de sessão
    bem_vindo.php          # Página inicial pós-login
    menu.php               # Navegação entre etapas
    formulario.php         # Compatibilidade/redirecionamento
    criaCookie.php         # Utilitário para criar cookie
    acessaCookie.php       # Visualizador de cookie
    delete.php             # Limpeza de cookie
    vestibular_pessoal.php # Etapa 1: Dados pessoais
    vestibular_endereco.php# Etapa 2: Endereço
    vestibular_cursos.php  # Etapa 3: Opções de curso
    vestibular_resumo.php  # Resumo final
    /assets
      styles.css           # Estilos CSS responsivos
  /config
    users.php              # Credenciais de usuários
  README.md                # Esta documentação
```

---

**Desenvolvido como projeto avaliativo de Programação para Web 2**  
**Tecnologias:** PHP Procedural, HTML5, CSS3  
**Ambiente:** XAMPP (Apache + PHP)  
**Persistência:** Cookie JSON (client-side)