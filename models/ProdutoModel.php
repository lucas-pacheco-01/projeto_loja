<?php
class ProdutoModel
{

    private $pdo;

    public function __construct()
    {
        require 'config/conexao.php';
        $this->pdo = $pdo;
    }

    public function criar($nome, $descricao, $preco, $estoque, $imagem_url)
    {
        try {

            $sql = "INSERT INTO PRODUTOS (nome, descricao, preco, estoque, imagem_url) 
                    VALUES (?, ?, ?, ?, ?)";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([$nome, $descricao, $preco, $estoque, $imagem_url]);

            return true;
        } catch (PDOException $e) {

            echo "Erro ao inserir: " . $e->getMessage();
            return false;
        }
    }

    public function buscarTodos()
    {
        try {

            $sql = "SELECT * FROM PRODUTOS WHERE estoque > 0 ORDER BY nome ASC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll();
        } catch (PDOException $e) {
            echo "Erro ao buscar produtos: " . $e->getMessage();
            return [];
        }
    }

    public function buscarPorId($id_produto)
    {
        try {

            $sql = "SELECT * FROM PRODUTOS WHERE id_produto = ?";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id_produto]);

            return $stmt->fetch();
        } catch (PDOException $e) {

            echo "Erro ao buscar produto: " . $e->getMessage();
            return false;
        }
    }
}
