<?php
require_once 'models/ProdutoModel.php';

class ProdutoController
{

    private function verificarAdmin()
    {

        if (!isset($_SESSION['cliente_tipo']) || $_SESSION['cliente_tipo'] != 'admin') {

            header('Location: index.php?rota=home&erro=acesso_negado');
            exit;
        }
    }

    public function cadastrar()
    {
        $this->verificarAdmin();

        $view_content = 'views/produtos/cadastro.php';

        $view_css_files = ['assets/css/formularios.css'];

        require 'views/template.php';
    }

    public function salvar()
    {
        $this->verificarAdmin();

        $nome = $_POST['nome'];
        $preco = $_POST['preco'];
        $estoque = $_POST['estoque'];
        $descricao = $_POST['descricao'];
        $imagem_url = $_POST['imagem_url'];

        $modelo = new ProdutoModel();
        $sucesso = $modelo->criar($nome, $descricao, $preco, $estoque, $imagem_url);

        if ($sucesso) {

            header('Location: index.php?rota=produto&acao=listar&status=sucesso');
        } else {

            header('Location: index.php?rota=produto&acao=cadastrar&status=erro');
        }
        exit;
    }

    public function listar()
    {
        $modelo = new ProdutoModel();
        $produtos = $modelo->buscarTodos();

        $view_content = 'views/produtos/lista.php';

        $view_css_files = ['assets/css/produtos.css'];

        require 'views/template.php';
    }
}
