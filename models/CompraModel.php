<?php
require_once 'models/ProdutoModel.php';
require_once 'models/ClienteModel.php';

class CompraModel
{

    private $pdo;

    public function __construct()
    {
        require 'config/conexao.php';
        $this->pdo = $pdo;
    }

    public function criar(
        $id_cliente,
        $id_endereco,
        $carrinho_sessao,
        $valor_frete,
        $valor_total
    ) {

        $clienteModel = new ClienteModel();
        $produtoModel = new ProdutoModel();

        try {

            $this->pdo->beginTransaction();

            $endereco = $clienteModel->buscarEnderecoPorId($id_endereco);
            if (!$endereco) {
                throw new Exception("Endereço não encontrado.");
            }

            $sql_compra = "INSERT INTO COMPRAS (
                                id_cliente, valor_total, valor_frete, 
                                cep_entrega, rua_entrega, numero_entrega, complemento_entrega,
                                bairro_entrega, cidade_entrega, estado_entrega, status
                            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pendente')";

            $stmt_compra = $this->pdo->prepare($sql_compra);
            $stmt_compra->execute([
                $id_cliente,
                $valor_total,
                $valor_frete,
                $endereco['cep'],
                $endereco['rua'],
                $endereco['numero'],
                $endereco['complemento'],
                $endereco['bairro'],
                $endereco['cidade'],
                $endereco['estado']
            ]);

            $id_compra_nova = $this->pdo->lastInsertId();

            $sql_itens = "INSERT INTO ITENS_COMPRA (id_compra, id_produto, quantidade, preco_unitario) 
                          VALUES (?, ?, ?, ?)";
            $stmt_itens = $this->pdo->prepare($sql_itens);

            $sql_estoque = "UPDATE PRODUTOS SET estoque = estoque - ? WHERE id_produto = ?";
            $stmt_estoque = $this->pdo->prepare($sql_estoque);

            foreach ($carrinho_sessao as $id_produto => $quantidade) {

                $produto = $produtoModel->buscarPorId($id_produto);

                if (!$produto) {
                    throw new Exception("Produto ID $id_produto não encontrado.");
                }

                $stmt_itens->execute([
                    $id_compra_nova,
                    $id_produto,
                    $quantidade,
                    $produto['preco']
                ]);

                $stmt_estoque->execute([
                    $quantidade,
                    $id_produto
                ]);
            }

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {

            $this->pdo->rollBack();
            echo "Erro ao processar a compra: " . $e->getMessage();
            return false;
        }
    }
}
