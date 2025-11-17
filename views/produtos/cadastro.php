<h2>Cadastrar Novo Produto</h2>

<form action="index.php?rota=produto&acao=salvar" method="POST">

    <div>
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required>
    </div>

    <div>
        <label for="descricao">Descrição:</label>
        <textarea id="descricao" name="descricao"></textarea>
    </div>

    <div>
        <label for="preco">Preço (R$):</label>
        <input type="number" id="preco" name="preco" step="0.01" required>
    </div>

    <div>
        <label for="estoque">Estoque:</label>
        <input type="number" id="estoque" name="estoque" required>
    </div>

    <div>
        <label for="imagem_url">URL da Imagem:</label>
        <input type="text" id="imagem_url" name="imagem_url">
    </div>

    <br>
    <button type="submit">Salvar Produto</button>
</form>