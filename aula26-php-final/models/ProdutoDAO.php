<?php
// funcoes_produtos.php — funções reutilizáveis

/**
 * Retorna o array de produtos.
 */
function obterProdutos(PDO $pdo): array {
    $stmt = $pdo->query('SELECT * FROM produtos ORDER BY nome');
    return $stmt->fetchAll();
}


/**
 * Renderiza a tabela HTML com a lista de produtos.
 */
function exibirTabelaProdutos(array $produtos): void {

    if (empty($produtos)) {
        echo "<p>Nenhum produto encontrado.</p>";
        return;
    }

    echo "<table>\n";
    echo "  <thead>\n";
    echo "    <tr><th>ID</th><th>Nome</th><th>Descrição</th><th>Preço</th><th>Estoque</th><th>Imagem</th><th>Ações</th></tr>\n";
    echo "  </thead>\n";
    echo "  <tbody>\n";

    foreach ($produtos as $indice => $produto) {

        echo "<tr>";
    
        $num = $indice + 1;
        $id = htmlspecialchars($produto['id']);
        $nome = htmlspecialchars($produto['nome']);
        $descricao = htmlspecialchars($produto['descricao']);

        $preco = "R$ " . number_format(
            $produto['preco'],
            2,
            ",",
            "."
        );

        $estoque = htmlspecialchars($produto['estoque']);
        $imagem = htmlspecialchars($produto['imagem']);

        echo "<tr>\n";

        echo "<td>{$id}</td>\n";
        echo "<td>{$nome}</td>\n";
        echo "<td>{$descricao}</td>\n";
        echo "<td>{$preco}</td>\n";
        echo "<td>{$estoque}</td>\n";

        echo "<td>
                <img src='{$imagem}' width='60'>
              </td>";

              echo "<td>
              <a href='views/produtos/editar_produto.php?id={$produto['id']}'>
                  <button>Editar</button>
              </a>
      
              <a href='views/produtos/excluir_produto.php?id={$produto['id']}'
                 onclick=\"return confirm('Deseja realmente excluir este produto?')\">
                  <button>Excluir</button>
              </a>
            </td>";

        echo "</tr>\n";
    }

    echo "  </tbody>\n";
    echo "</table>\n";
}
?>