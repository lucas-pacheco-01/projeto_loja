<?php
require_once 'models/ClienteModel.php';

class ClienteController
{

    public function cadastrar()
    {
        $msg_erro = null;

        if (isset($_GET['status']) && $_GET['status'] == 'erro_cadastro') {
            $msg_erro = "Erro ao cadastrar. O email ou CPF já podem existir.";
        }

        $view_content = 'views/clientes/cadastro.php';

        $view_css_files = [
            'assets/css/formularios.css',
            'assets/css/mensagens.css'
        ];

        require 'views/template.php';
    }

    public function salvar()
    {
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $cpf = $_POST['cpf'];
        $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

        $cep = $_POST['cep'];
        $rua = $_POST['rua'];
        $numero = $_POST['numero'];
        $complemento = $_POST['complemento'];
        $bairro = $_POST['bairro'];
        $cidade = $_POST['cidade'];
        $estado = $_POST['estado'];

        $modelo = new ClienteModel();

        $sucesso = $modelo->criar(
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
        );

        if ($sucesso) {
            header('Location: index.php?rota=cliente&acao=login&status=sucesso_cadastro');
        } else {
            header('Location: index.php?rota=cliente&acao=cadastrar&status=erro_cadastro');
        }
        exit;
    }

    public function login()
    {
        $msg_sucesso = null;
        $msg_erro = null;

        if (isset($_GET['status']) && $_GET['status'] == 'sucesso_cadastro') {
            $msg_sucesso = "Cadastro realizado com sucesso! Faça seu login.";
        }

        if (isset($_GET['erro']) && $_GET['erro'] == 'autenticacao') {
            $msg_erro = "Email ou senha incorretos. Tente novamente.";
        }

        $view_content = 'views/clientes/login.php';

        $view_css_files = [
            'assets/css/formularios.css',
            'assets/css/mensagens.css'
        ];

        require 'views/template.php';
    }

    public function autenticar()
    {
        $email = $_POST['email'];
        $senha_digitada = $_POST['senha'];

        $modelo = new ClienteModel();
        $cliente = $modelo->buscarPorEmail($email);

        if ($cliente && password_verify($senha_digitada, $cliente['senha'])) {

            $_SESSION['cliente_id'] = $cliente['id_cliente'];
            $_SESSION['cliente_nome'] = $cliente['nome'];

            $_SESSION['cliente_tipo'] = $cliente['tipo'];

            header('Location: index.php?rota=home');
        } else {
            header('Location: index.php?rota=cliente&acao=login&erro=autenticacao');
        }
        exit;
    }

    public function logout()
    {
        session_unset();
        session_destroy();

        header('Location: index.php?rota=home');
        exit;
    }
}
