<?php
require_once __DIR__ . "/../../config/database.php";
include __DIR__ . "/../cabecalho.php";

$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $created_at = date('Y-m-d H:i:s');

    if (empty($nome) || empty($email)) {

        $erro = "Nome e E-mail são obrigatórios!";

    } else {

        $stmt = $pdo->prepare(
            "INSERT INTO contato (nome, email, telefone, created_at)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->execute([
            $nome,
            $email,
            $telefone,
            $created_at
        ]);

        header("Location: ../../index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Contato</title>
</head>
<body>

<h2>Cadastro de Contato</h2>

<a href="../../index.php">
    <button type="button">Voltar</button>
</a>

<br><br>

<?php if (!empty($erro)): ?>
    <p><?= $erro ?></p>
<?php endif; ?>

<form method="POST">

    <label>Nome:</label><br>
    <input type="text" name="nome" required>
    <br><br>

    <label>E-mail:</label><br>
    <input type="email" name="email" required>
    <br><br>

    <label>Telefone:</label><br>
    <input type="text" name="telefone">
    <br><br>

    <button type="submit">Cadastrar</button>

</form>

</body>
</html>