<?php
include "../../config/database.php";

$id = $_GET["id"] ?? "";

$sql = "DELETE FROM contato WHERE id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([$id]);

header("Location: ../../index.php?pagina=contatos");
exit;
exit;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excluir</title>
</head>
<body>
    
</body>
</html>
    <form method="POST" action="excluir_contato.php?id=<?= $id ?>">
        <input>Certeza que deseja excluir este contato?</input>
    <button type="submit">Confirmar</button>
