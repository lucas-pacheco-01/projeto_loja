<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Minha Loja</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <?php if (isset($view_css_files) && is_array($view_css_files)): ?>
        <?php foreach ($view_css_files as $css_file): ?>
            <link rel="stylesheet" href="<?php echo $css_file; ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>

<body>

    <header class="main-header">
        <a href="index.php?rota=home" class="logo">MinhaLoja</a>

        <nav>
            <a href="index.php?rota=produto&acao=listar">Produtos</a>
            <a href="index.php?rota=carrinho&acao=ver">Carrinho</a>

            <?php

            if (isset($_SESSION['cliente_tipo']) && $_SESSION['cliente_tipo'] == 'admin'):
            ?>
                <a href="index.php?rota=produto&acao=cadastrar" style="color:red; font-weight:bold;">(Admin) Cad. Produto</a>
            <?php endif; ?>
            <?php if (isset($_SESSION['cliente_id'])): ?>
                <span>Olá, <?php echo htmlspecialchars($_SESSION['cliente_nome']); ?>!</span>
                <a href="index.php?rota=cliente&acao=logout">Sair</a>
            <?php else: ?>
                <a href="index.php?rota=cliente&acao=login">Login</a>
                <a href="index.php?rota=cliente&acao=cadastrar">Cadastre-se</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="container">
        <?php

        if (isset($view_content)) {
            require $view_content;
        } else {
            echo "<p>Erro: Conteúdo da página não encontrado.</p>";
        }
        ?>
    </main>

</body>

</html>