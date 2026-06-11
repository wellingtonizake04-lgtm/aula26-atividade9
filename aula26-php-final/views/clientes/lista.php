<?php
// clientes.php — página principal de clientes

require_once __DIR__ . "/../../config/database.php";
include __DIR__ . "/../cabecalho.php";
include_once __DIR__ . "/../../models/ClienteDAO.php";

$clientes = obterClientes($pdo);
exibirTabelaClientes($clientes);
?>

<a href="../../index.php?pagina=cadastro_cliente">
    <button>Realizar Cadastro</button>
</a>

</body>
</html>