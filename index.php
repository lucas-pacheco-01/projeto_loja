<?php
session_start();

require_once 'config/conexao.php';

$rota = $_GET['rota'] ?? 'home';
$acao = $_GET['acao'] ?? 'index';

$nomeController = ucfirst($rota) . 'Controller';
$arquivoController = 'controllers/' . $nomeController . '.php';

if (file_exists($arquivoController)) {

    require_once $arquivoController;

    if (class_exists($nomeController)) {

        $controller = new $nomeController();

        if (method_exists($controller, $acao)) {
            $controller->$acao();
        } else {
            echo "Erro: Ação '$acao' não encontrada no controlador '$nomeController'.";
        }
    } else {
        echo "Erro: Classe '$nomeController' não encontrada no arquivo '$arquivoController'.";
    }
} else {

    if ($rota == 'home') {
        require_once 'controllers/ProdutoController.php';
        $controller = new ProdutoController();
        $controller->listar();
    } else {
        echo "Erro 404: Rota '$rota' não encontrada.";
    }
}
