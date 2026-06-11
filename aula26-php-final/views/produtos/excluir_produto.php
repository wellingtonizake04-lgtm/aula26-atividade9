<?php
include "../../config/database.php";

$id=$_GET["id"]??"";

$sql="DELETE FROM produtos WHERE id=?";

$stmt=$pdo->prepare($sql);
$stmt->execute([$id]);

header("Location: ../../index.php?pagina=produtos");
exit;
exit;
?>