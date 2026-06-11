<?php
// funcoes.php — funções reutilizáveis

/**
 * Retorna o array de contatos.
 * Em um projeto real, isso viria do banco de dados.
 */
function obterContatos(PDO $pdo): array {
	$stmt = $pdo->query('SELECT * FROM contato ORDER BY nome');
	return $stmt->fetchAll();
}
 

/**
 * Renderiza a tabela HTML com a lista de contatos.
 */
function exibirTabelaContatos(array $contatos): void {
    if (empty($contatos)) {
        echo "<p>Nenhum contato encontrado.</p>";
        return;
    }
    echo "<table>\n";
    echo "  <thead>\n";
    echo "    <tr><th>#</th><th>Nome</th><th>E-mail</th><th>Telefone</th><th>Horário</th><th>Ações</th></tr>\n";
    echo "  </thead>\n";
    echo "  <tbody>\n";

    foreach ($contatos as $indice => $contato) {

        echo "<tr>";
        $num = $indice + 1;
        $nome  = htmlspecialchars($contato['nome']);
        $email = htmlspecialchars($contato['email']);
        $telefone  = htmlspecialchars($contato['telefone']);
        $created_at = htmlspecialchars($contato['created_at']);


        echo "<td>{$num}</td>\n";
        echo "<td>{$nome}</td>\n";
        echo "<td>{$email}</td>\n";
        echo "<td>{$telefone}</td>\n";
        echo "<td>{$created_at}</td>\n";
    
        echo "<td>
                <a href='views/contatos/editar_contato.php?id={$contato['id']}'>
                    <button>Editar</button>
                </a>
    
                <a href='views/contatos/excluir_contato.php?id={$contato['id']}'
                   onclick=\"return confirm('Deseja realmente excluir este contato?')\">
                    <button>Excluir</button>
                </a>
              </td>";
    
        echo "</tr>\n";
    }
    echo "  </tbody>\n";
    echo "</table>\n";
}
