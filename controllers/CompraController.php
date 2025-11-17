<?php
require_once 'models/ClienteModel.php';
require_once 'models/ProdutoModel.php';
require_once 'models/CompraModel.php';

class CompraController
{
    public function finalizar()
    {

        if (!isset($_SESSION['cliente_id'])) {
            header('Location: index.php?rota=cliente&acao=login');
            exit;
        }

        $idCliente = $_SESSION['cliente_id'];

        $clienteModel = new ClienteModel();
        $enderecos = $clienteModel->buscarEnderecosPorClienteId($idCliente);

        $carrinho_sessao = $_SESSION['carrinho'] ?? [];
        $produtoModel = new ProdutoModel();
        $carrinho_completo = [];
        $total_geral = 0;

        foreach ($carrinho_sessao as $id_produto => $quantidade) {
            $produto = $produtoModel->buscarPorId($id_produto);
            if ($produto) {
                $subtotal = $produto['preco'] * $quantidade;
                $total_geral += $subtotal;
                $carrinho_completo[] = [
                    'nome' => $produto['nome'],
                    'quantidade' => $quantidade,
                    'subtotal' => $subtotal
                ];
            }
        }

        $view_content = 'views/compra/checkout.php';

        $view_css_files = [
            'assets/css/carrinho.css',
            'assets/css/formularios.css'
        ];

        require 'views/template.php';
    }

    public function processar()
    {

        if (!isset($_SESSION['cliente_id'])) {
            header('Location: index.php?rota=cliente&acao=login');
            exit;
        }
        if (empty($_SESSION['carrinho'])) {
            header('Location: index.php?rota=produto&acao=listar');
            exit;
        }

        $id_cliente = $_SESSION['cliente_id'];
        $carrinho_sessao = $_SESSION['carrinho'];
        $id_endereco = $_POST['id_endereco'];
        $valor_frete = $_POST['valor_frete'];
        $valor_total = $_POST['valor_total'];

        $compraModel = new CompraModel();
        $sucesso = $compraModel->criar(
            $id_cliente,
            $id_endereco,
            $carrinho_sessao,
            $valor_frete,
            $valor_total
        );

        if ($sucesso) {
            unset($_SESSION['carrinho']);
            header('Location: index.php?rota=compra&acao=sucesso');
        } else {
            header('Location: index.php?rota=compra&acao=finalizar&erro=processamento');
        }
        exit;
    }


    public function sucesso()
    {
        $view_content = 'views/compra/sucesso.php';

        require 'views/template.php';
    }

    public function calcularFrete()
    {
        $cep = $_GET['cep'] ?? '00000000';

        $cep = preg_replace("/[^0-9]/", "", $cep);

        $primeiroDigito = substr($cep, 0, 1);
        $valor_frete = 10.00;

        switch ($primeiroDigito) {
            case '0': // SP Capital
            case '1': // SP Interior
            case '2': // RJ, ES
                $valor_frete = 15.50; // Sudeste
                break;
            case '8': // PR, SC
            case '9': // RS
                $valor_frete = 22.70; // Sul
                break;
            case '4': // BA, SE
            case '5': // PE, AL, PB, RN
                $valor_frete = 35.20; // Nordeste
                break;
            case '6': // CE, PI, MA, PA, AP, AM, RR, AC
                $valor_frete = 48.00; // Norte
                break;
            case '7': // DF, GO, TO, MT, MS
                $valor_frete = 28.10; // Centro-Oeste
                break;
                // 3 (MG) fica no padrão de 10.00
        }

        $resposta = [
            'valor_frete' => $valor_frete,
            'valor_formatado' => 'R$ ' . number_format($valor_frete, 2, ',', '.')
        ];

        header('Content-Type: application/json');
        echo json_encode($resposta);
        exit;
    }
}
