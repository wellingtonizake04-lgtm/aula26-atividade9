<?php
require_once __DIR__ . "/../../config/database.php";
include __DIR__ . "/../cabecalho.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $cpf = $_POST["cpf"];
    $email = $_POST["email"];
    $endereco = $_POST["endereco"];

    if (!preg_match("/^\d{3}\.\d{3}\.\d{3}\-\d{2}$/", $cpf)) {
        $erro = "CPF inválido. Use o formato 000.000.000-00";
    }

    if (empty($erro)) {

        $sql = "INSERT INTO cliente
                (nome, cpf, email,  endereco)
                VALUES (?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $nome,
            $cpf,
            $email,
            $endereco
        ]);

        header("Location: ../../index.php?pagina=clientes");
exit;
        exit;
    }
}
?>

<h2>Cadastro de Cliente</h2>

<?php
if (!empty($erro)) {
    echo "<p>{$erro}</p>";
}
?>

<form action="" method="POST">

    <label>Nome:</label><br>
    <input type="text" name="nome" required>
    <br><br>

    <label>CPF:</label><br>
    <input type="text" name="cpf" placeholder="000.000.000-00" required>
    <br><br>

    <label>E-mail:</label><br>
    <input type="email" name="email" required>
    <br><br>

    <label>Endereço:</label><br>
    <input type="text" name="endereco">
    <br><br>

    <button type="submit">
        Cadastrar
    </button>

</form>

</body>
</html>