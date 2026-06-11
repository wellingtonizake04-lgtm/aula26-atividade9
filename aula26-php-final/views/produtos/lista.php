<?php
// produtos.php — página principal de produtos

require_once __DIR__ . "/../../config/database.php";
include __DIR__ . "/../cabecalho.php";
include_once __DIR__ . "/../../models/ProdutoDAO.php";

$produtos = obterProdutos($pdo);
exibirTabelaProdutos($produtos);
?>

<a href="../../index.php?pagina=cadastro_produto">
    <button>Realizar Cadastro</button>
</a>

</body>
</html>