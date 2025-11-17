<h2>Nossos Produtos</h2>

<div class="vitrine">
    <?php
    if (isset($produtos) && !empty($produtos)) {

        foreach ($produtos as $produto) {
            echo '<div class="card-produto">';

            $imagem = $produto['imagem_url'] ?: 'https://via.placeholder.com/250x200';
            echo '<img src="' . htmlspecialchars($imagem) . '" alt="' . htmlspecialchars($produto['nome']) . '">';

            echo '<h3>' . htmlspecialchars($produto['nome']) . '</h3>';

            $preco_formatado = 'R$ ' . number_format($produto['preco'], 2, ',', '.');
            echo '<div class="preco">' . $preco_formatado . '</div>';

            echo '<p>' . htmlspecialchars($produto['descricao']) . '</p>';

            echo '<a href="index.php?rota=carrinho&acao=adicionar&id=' . $produto['id_produto'] . '">Adicionar ao Carrinho</a>';

            echo '</div>';
        }
    } else {
        echo '<p>Nenhum produto encontrado no momento.</p>';
    }
    ?>
</div>