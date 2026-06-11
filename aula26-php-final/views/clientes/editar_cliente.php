<?php
require_once __DIR__ . "/../../config/database.php";
include __DIR__ . "/../cabecalho.php";

$id = $_GET["id"] ?? "";

$sql = "SELECT * FROM cliente WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$cliente = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $cpf = $_POST["cpf"];
    $email = $_POST["email"];
    $endereco = $_POST["endereco"];

    $sql = "UPDATE cliente
            SET nome = ?, cpf = ?, email = ?, endereco = ?
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $nome,
        $cpf,
        $email,
        $endereco,
        $id
    ]);

    header("Location: ../../index.php?pagina=clientes");
exit;
    exit;
}
?>

<form method="POST" action="editar_cliente.php?id=<?= $id ?>">

    <label>Nome:</label><br>
    <input type="text" name="nome"
           value="<?= $cliente["nome"] ?>">
    <br><br>

    <label>CPF:</label><br>
    <input type="text" name="cpf"
           value="<?= $cliente["cpf"] ?>">
    <br><br>

    <label>E-mail:</label><br>
    <input type="email" name="email"
           value="<?= $cliente["email"] ?>">
    <br><br>

    <label>Endereço:</label><br>
    <input type="text" name="endereco"
           value="<?= $cliente["endereco"] ?>">
    <br><br>

    <button type="submit">
        Salvar
    </button>

</form>