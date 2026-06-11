<?php
require_once __DIR__ . "/../../config/database.php";
include __DIR__ . "/../cabecalho.php";

$id = $_GET["id"] ?? "";

$sql = "SELECT * FROM contato WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$contato = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $telefone = $_POST["telefone"];

    $sql = "UPDATE contato
            SET nome = ?, email = ?, telefone = ?
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $nome,
        $email,
        $telefone,
        $id
    ]);
    header("Location: ../../index.php?pagina=contatos");
exit;
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário de Contato</title>
</head>
<body>

    <h2>Editor de Contato</h2>

    <form method="POST" action="editar_contato.php?id=<?= $id ?>">


    <label>Nome:</label><br>
    <input type="text" name="nome"
           value="<?= $contato["nome"] ?? "" ?>">
    <br><br>

    <label>E-mail:</label><br>
    <input type="email" name="email"
           value="<?= $contato["email"] ?? "" ?>">
    <br><br>

    <label>Telefone:</label><br>
    <input type="text" name="telefone"
           value="<?= $contato["telefone"] ?? "" ?>">
    <br><br>

    <button type="submit">Salvar</button>

</form>