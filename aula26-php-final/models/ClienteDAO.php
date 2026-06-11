<?php

function obterClientes(PDO $pdo): array {
    $stmt = $pdo->query('SELECT * FROM cliente ORDER BY nome');
    return $stmt->fetchAll();
}

function exibirTabelaClientes(array $clientes): void {

    if (empty($clientes)) {
        echo "<p>Nenhum cliente encontrado.</p>";
        return;
    }

    echo "<table>\n";
    echo "  <thead>\n";
    echo "    <tr><th>#</th><th>Nome</th><th>CPF</th><th>E-mail</th><th>Endereço</th><th>Horário</th><th>Ações</th></tr>\n";
    echo "  </thead>\n";

    echo "  <tbody>\n";

    foreach ($clientes as $indice => $cliente) {

        echo "<tr>";
        $num = $indice + 1;
        $nome = htmlspecialchars($cliente['nome']);
        $cpf = htmlspecialchars($cliente['cpf']);
        $email = htmlspecialchars($cliente['email']);
        $endereco = htmlspecialchars($cliente['endereco']);
        $created_at = htmlspecialchars($cliente['created_at']);

        echo "    <tr>\n";
        echo "      <td>{$num}</td>\n";
        echo "      <td>{$nome}</td>\n";
        echo "      <td>{$cpf}</td>\n";
        echo "      <td>{$email}</td>\n";
        echo "      <td>{$endereco}</td>\n";
        echo "      <td>{$created_at}</td>\n";

        echo "<td>
                <a href='views/clientes/editar_cliente.php?id={$cliente['id']}'>
                    <button>Editar</button>
                </a>
              </td>";

        echo "<td>
                <a href='views/clientes/excluir_cliente.php?id={$cliente['id']}'
                   onclick=\"return confirm('Deseja realmente excluir este cliente?')\">
                    <button>Excluir</button>
                </a>
              </td>";

        echo "    </tr>\n";
    }

    echo "  </tbody>\n";
    echo "</table>\n";
}

?>