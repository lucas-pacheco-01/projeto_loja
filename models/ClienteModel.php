<?php
class ClienteModel
{

    private $pdo;

    public function __construct()
    {
        require 'config/conexao.php';
        $this->pdo = $pdo;
    }

    public function criar(
        $nome,
        $email,
        $cpf,
        $senha,
        $cep,
        $rua,
        $numero,
        $complemento,
        $bairro,
        $cidade,
        $estado
    ) {

        try {

            $this->pdo->beginTransaction();

            $sql_cliente = "INSERT INTO CLIENTES (nome, email, cpf, senha) 
                            VALUES (?, ?, ?, ?)";

            $stmt_cliente = $this->pdo->prepare($sql_cliente);
            $stmt_cliente->execute([$nome, $email, $cpf, $senha]);

            $id_cliente_novo = $this->pdo->lastInsertId();

            $sql_endereco = "INSERT INTO ENDERECOS 
                             (id_cliente, cep, rua, numero, complemento, bairro, cidade, estado) 
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt_endereco = $this->pdo->prepare($sql_endereco);
            $stmt_endereco->execute([
                $id_cliente_novo,
                $cep,
                $rua,
                $numero,
                $complemento,
                $bairro,
                $cidade,
                $estado
            ]);

            $this->pdo->commit();
            return true;
        } catch (PDOException $e) {

            $this->pdo->rollBack();

            if ($e->getCode() == 23000) {
                echo "Erro: Email ou CPF já cadastrado.";
            } else {
                echo "Erro ao cadastrar: " . $e->getMessage();
            }
            return false;
        }
    }

    public function buscarPorEmail($email)
    {
        try {

            $sql = "SELECT * FROM CLIENTES WHERE email = ?";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([$email]);

            return $stmt->fetch();
        } catch (PDOException $e) {
            echo "Erro ao buscar cliente: " . $e->getMessage();
            return false;
        }
    }

    public function buscarEnderecosPorClienteId($id_cliente)
    {
        try {

            $sql = "SELECT * FROM ENDERECOS WHERE id_cliente = ?";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id_cliente]);

            return $stmt->fetchAll();
        } catch (PDOException $e) {
            echo "Erro ao buscar endereços: " . $e->getMessage();
            return [];
        }
    }

    public function buscarEnderecoPorId($id_endereco)
    {
        try {
            $sql = "SELECT * FROM ENDERECOS WHERE id_endereco = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id_endereco]);

            return $stmt->fetch();
        } catch (PDOException $e) {
            echo "Erro ao buscar endereço: " . $e->getMessage();
            return false;
        }
    }
}
