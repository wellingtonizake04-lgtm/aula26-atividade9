<?php
include "../../config/database.php";

$id = $_GET["id"] ?? "";

$sql = "DELETE FROM cliente WHERE id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([$id]);

header("Location: ../../index.php?pagina=contatos");
exit;

exit;
?>