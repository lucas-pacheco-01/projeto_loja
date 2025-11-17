<h1>Meu Carrinho</h1>
<a href="index.php?rota=produto&acao=listar">Continuar Comprando</a>
<hr>

<?php if (empty($carrinho_completo)): ?>

    <p>Seu carrinho está vazio.</p>

<?php else: ?>

    <form action="index.php?rota=carrinho&acao=atualizar" method="POST">
        <table>
            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Preço Unit.</th>
                    <th>Qtd.</th>
                    <th>Subtotal</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($carrinho_completo as $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['nome']); ?></td>
                        <td>R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?></td>

                        <td>
                            <input type="number"
                                name="quantidades[<?php echo $item['id_produto']; ?>]"
                                value="<?php echo $item['quantidade']; ?>"
                                min="0"
                                style="width: 60px;">
                        </td>

                        <td>R$ <?php echo number_format($item['subtotal'], 2, ',', '.'); ?></td>

                        <td>
                            <a href="index.php?rota=carrinho&acao=remover&id=<?php echo $item['id_produto']; ?>"
                                style="color:red; text-decoration:none;"
                                onclick="return confirm('Tem certeza que deseja remover este item?');">
                                Remover
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <button type="submit" style="background-color: #007bff; color: white; padding: 10px; border: none; cursor: pointer; border-radius: 4px;">
            Atualizar Quantidades
        </button>

    </form>
    <div class="total">
        <p>Total Geral: R$ <?php echo number_format($total_geral, 2, ',', '.'); ?></p>
    </div>

    <br>

    <a href="index.php?rota=compra&acao=finalizar" style="background-color: green; color: white; padding: 10px; text-decoration: none;">
        Finalizar Compra
    </a>

<?php endif; ?>