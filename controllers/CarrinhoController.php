<?php
require_once 'models/ProdutoModel.php';

class CarrinhoController
{

    public function adicionar()
    {
        $id_produto = $_GET['id'];

        $quantidade = 1;

        if (!isset($_SESSION['carrinho'])) {
            $_SESSION['carrinho'] = [];
        }

        if (isset($_SESSION['carrinho'][$id_produto])) {
            $_SESSION['carrinho'][$id_produto] += $quantidade;
        } else {
            $_SESSION['carrinho'][$id_produto] = $quantidade;
        }

        header('Location: index.php?rota=carrinho&acao=ver');
        exit;
    }

    public function ver()
    {
        if (!isset($_SESSION['carrinho'])) {
            $_SESSION['carrinho'] = [];
        }

        $carrinho_sessao = $_SESSION['carrinho'];

        $produtoModel = new ProdutoModel();
        $carrinho_completo = [];
        $total_geral = 0;

        foreach ($carrinho_sessao as $id_produto => $quantidade) {

            $produto = $produtoModel->buscarPorId($id_produto);

            if ($produto) {
                $subtotal = $produto['preco'] * $quantidade;
                $total_geral += $subtotal;

                $carrinho_completo[] = [
                    'id_produto' => $id_produto,
                    'nome' => $produto['nome'],
                    'preco' => $produto['preco'],
                    'imagem_url' => $produto['imagem_url'],
                    'quantidade' => $quantidade,
                    'subtotal' => $subtotal
                ];
            }
        }

        $view_content = 'views/carrinho/ver.php';

        $view_css_files = ['assets/css/carrinho.css'];

        require 'views/template.php';
    }

    public function remover()
    {
        $id_produto = $_GET['id'] ?? null;

        if ($id_produto && isset($_SESSION['carrinho'][$id_produto])) {

            unset($_SESSION['carrinho'][$id_produto]);
        }

        header('Location: index.php?rota=carrinho&acao=ver');
        exit;
    }

    public function atualizar()
    {

        if (isset($_POST['quantidades']) && is_array($_POST['quantidades'])) {

            foreach ($_POST['quantidades'] as $id_produto => $quantidade) {

                $quantidade = (int)$quantidade;

                if (isset($_SESSION['carrinho'][$id_produto])) {

                    if ($quantidade > 0) {

                        $_SESSION['carrinho'][$id_produto] = $quantidade;
                    } else {

                        unset($_SESSION['carrinho'][$id_produto]);
                    }
                }
            }
        }

        header('Location: index.php?rota=carrinho&acao=ver');
        exit;
    }
}
