<h2>Crie sua Conta</h2>

<?php if (isset($msg_erro)): ?>
    <div class="msg-erro">
        <?php echo htmlspecialchars($msg_erro); ?>
    </div>
<?php endif; ?>

<form action="index.php?rota=cliente&acao=salvar" method="POST">

    <h3>Dados Pessoais</h3>
    <div>
        <label for="nome">Nome Completo:</label>
        <input type="text" id="nome" name="nome" required>
    </div>
    <div>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
    </div>
    <div>
        <label for="cpf">CPF:</label>
        <input type="text" id="cpf" name="cpf" required>
    </div>
    <div>
        <label for="senha">Senha:</label>
        <input type="password" id="senha" name="senha" required>
    </div>

    <hr>

    <h3>Endereço de Entrega</h3>
    <div>
        <label for="cep">CEP:</label>
        <input type="text" id="cep" name="cep" required>
    </div>
    <div>
        <label for="rua">Rua:</label>
        <input type="text" id="rua" name="rua" readonly>
    </div>
    <div>
        <label for="bairro">Bairro:</label>
        <input type="text" id="bairro" name="bairro" readonly>
    </div>
    <div>
        <label for="cidade">Cidade:</label>
        <input type="text" id="cidade" name="cidade" readonly>
    </div>
    <div>
        <label for="estado">Estado:</label>
        <input type="text" id="estado" name="estado" readonly>
    </div>
    <div>
        <label for="numero">Número:</label>
        <input type="text" id="numero" name="numero" required>
    </div>
    <div>
        <label for="complemento">Complemento (Apto, Bloco, etc.):</label>
        <input type="text" id="complemento" name="complemento">
    </div>

    <br>
    <button type="submit">Cadastrar</button>
</form>

<script src="assets/js/viacep.js" defer></script>