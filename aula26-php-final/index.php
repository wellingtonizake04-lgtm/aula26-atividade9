<?php

require_once __DIR__ . "/config/database.php";

$pagina = $_GET["pagina"] ?? "contatos";

switch ($pagina) {

    case "contatos":

        require_once __DIR__ . "/models/ContatoDAO.php";

        $contatos = obterContatos($pdo);

        require __DIR__ . "/views/contatos/lista.php";

        break;

    case "cadastro_contato":

        require __DIR__ . "/views/contatos/cadastro_contato.php";

        break;

    case "cadastro_cliente":

        require __DIR__ . "/views/clientes/cadastro_clientes.php";

        break;

    case "clientes":

        require_once __DIR__ . "/models/ClienteDAO.php";

        $clientes = obterClientes($pdo);

        require __DIR__ . "/views/clientes/lista.php";

        break;

    case "cadastro_produto":

        require __DIR__ . "/views/produtos/cadastro_produto.php";

        break;

    case "produtos":

        require_once __DIR__ . "/models/ProdutoDAO.php";

        $produtos = obterProdutos($pdo);

        require __DIR__ . "/views/produtos/lista.php";

        break;

    default:

        echo "<h2>Página não encontrada</h2>";

        break;
}