<h2>Acesse sua Conta</h2>

<?php if (isset($msg_sucesso)): ?>
    <div class="msg-sucesso">
        <?php echo htmlspecialchars($msg_sucesso); ?>
    </div>
<?php endif; ?>

<?php if (isset($msg_erro)): ?>
    <div class="msg-erro">
        <?php echo htmlspecialchars($msg_erro); ?>
    </div>
<?php endif; ?>

<form action="index.php?rota=cliente&acao=autenticar" method="POST">

    <div>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
    </div>
    <div>
        <label for="senha">Senha:</label>
        <input type="password" id="senha" name="senha" required>
    </div>

    <br>
    <button type="submit">Entrar</button>
</form>

<p>Não tem uma conta?
    <a href="index.php?rota=cliente&acao=cadastrar">Cadastre-se</a>
</p>