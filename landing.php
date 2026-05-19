<?php
// Inicia a sessão para resgatar os dados salvos no login
session_start();

// Regra de Negócio: Acesso Restrito
// Se a variável 'logado' não existir ou for falsa, expulsa o usuário de volta pro login
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: login.php");
    exit();
}

// Lógica de Logout (Sair)
// Se a URL contiver "?sair=true", nós destruímos a sessão
if (isset($_GET['sair'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Inicial</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <!-- O PHP imprime dinamicamente o nome salvo na sessão -->
        <h1>Bem-vindo, <?php echo $_SESSION['nome_usuario']; ?>!</h1>
        <nav>
            <ul>
                <li><a href="#">Início</a></li>
                <li><a href="#">Perfil</a></li>
                <!-- O link agora passa o parâmetro sair=true para o PHP processar o logout -->
                <li><a href="landing.php?sair=true">Sair</a></li> 
            </ul>
        </nav>
    </header>

    <main>
        <section>
            <h2>Conteúdo Exclusivo</h2>
            <p>Esta é a landing page genérica. Como você fez o login corretamente, o PHP validou sua sessão e permitiu o acesso a esta página.</p>
        </section>
    </main>

</body>
</html>