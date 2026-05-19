<?php
// Inicia a sessão para podermos armazenar dados do usuário logado
session_start();

// Simulando o banco de dados com variáveis genéricas
$usuario_correto = "admin";
$senha_correta = "1234";

// Variável para guardar mensagens de erro
$mensagem_erro = "";

// Verifica se o formulário foi enviado (se o método de requisição é POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Pega o que o usuário digitou no formulário
    $usuario_digitado = $_POST['usuario'];
    $senha_digitada = $_POST['senha'];

    // Lógica condicional básica para validar o acesso
    if ($usuario_digitado === $usuario_correto && $senha_digitada === $senha_correta) {
        // Credenciais corretas! Criamos a sessão e redirecionamos para a landing page
        $_SESSION['logado'] = true;
        $_SESSION['nome_usuario'] = $usuario_digitado;
        
        header("Location: landing.php");
        exit(); // Sempre use exit após um redirecionamento no PHP
    } else {
        // Credenciais incorretas, define o erro para exibir no HTML abaixo
        $mensagem_erro = "Usuário ou senha incorretos!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página de Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="login-container">
        <h2>Entrar no Sistema</h2>
        
        <!-- O formulário agora envia os dados para a própria página via POST -->
        <form action="login.php" method="POST"> 
            
            <label for="usuario">Usuário:</label>
            <input type="text" id="usuario" name="usuario" required>

            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" required>

            <!-- Se houver um erro, o PHP imprime este parágrafo -->
            <?php if ($mensagem_erro !== ""): ?>
                <p style="color: #ef4444; font-size: 14px; margin-bottom: 15px; text-align: center;">
                    <?php echo $mensagem_erro; ?>
                </p>
            <?php endif; ?>

            <button type="submit">Entrar</button>
        </form>
    </div>

</body>
</html>