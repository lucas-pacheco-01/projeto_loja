<h1>🎉 Pedido Realizado com Sucesso!</h1>

<?php if (isset($_SESSION['cliente_nome'])): ?>
    <p>Obrigado por comprar conosco, <?php echo htmlspecialchars($_SESSION['cliente_nome']); ?>!</p>
<?php endif; ?>

<p>Seu pedido foi processado e está sendo preparado para envio.</p>

<a href="index.php?rota=produto&acao=listar">Voltar para a loja</a>