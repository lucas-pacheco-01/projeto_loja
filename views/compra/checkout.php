<h1>Finalizar Compra</h1>
<a href="index.php?rota=carrinho&acao=ver">Voltar ao Carrinho</a>
<hr>

<form action="index.php?rota=compra&acao=processar" method="POST">

    <h3>Resumo do Pedido</h3>
    <ul>
        <?php foreach ($carrinho_completo as $item): ?>
            <li>
                <?php echo $item['quantidade']; ?>x
                <?php echo htmlspecialchars($item['nome']); ?>
                (R$ <?php echo number_format($item['subtotal'], 2, ',', '.'); ?>)
            </li>
        <?php endforeach; ?>
    </ul>

    <div id="total-container" data-subtotal="<?php echo $total_geral; ?>">
        <p>Subtotal: R$ <?php echo number_format($total_geral, 2, ',', '.'); ?></p>

        <p>Frete: <span id="display-frete">Selecione um endereço</span></p>

        <h3>Total: <span id="display-total">R$ <?php echo number_format($total_geral, 2, ',', '.'); ?></span></h3>
    </div>

    <hr>

    <h3>Selecione o Endereço de Entrega</h3>
    <?php if (empty($enderecos)): ?>
        <p>Você não tem endereços cadastrados.</p>
        <a href="index.php?rota=cliente&acao=cadastrar">Cadastrar Endereço</a>
    <?php else: ?>
        <?php foreach ($enderecos as $endereco): ?>
            <div>
                <input type="radio"
                    name="id_endereco"
                    value="<?php echo $endereco['id_endereco']; ?>"
                    class="radio-endereco"
                    data-cep="<?php echo htmlspecialchars($endereco['cep']); ?>"
                    required>
                <label>
                    <strong><?php echo htmlspecialchars($endereco['rua']); ?>, <?php echo htmlspecialchars($endereco['numero']); ?></strong><br>
                    <?php echo htmlspecialchars($endereco['bairro']); ?> - <?php echo htmlspecialchars($endereco['cidade']); ?>/<?php echo htmlspecialchars($endereco['estado']); ?><br>
                    CEP: <?php echo htmlspecialchars($endereco['cep']); ?>
                </label>
            </div>
            <br>
        <?php endforeach; ?>
    <?php endif; ?>

    <hr>

    <input type="hidden" name="valor_frete" id="hidden-frete" value="0">
    <input type="hidden" name="valor_total" id="hidden-total" value="<?php echo $total_geral; ?>">

    <button type="submit" id="btn-confirmar" style="background-color: green; color: white; padding: 15px;" disabled>
        Confirmar e Pagar
    </button>

</form>

<script src="assets/js/checkout.js" defer></script>