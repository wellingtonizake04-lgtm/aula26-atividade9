<?php
require_once __DIR__ . "/../../config/database.php";
include __DIR__ . "/../cabecalho.php";

$id=$_GET["id"]??"";

$sql="SELECT * FROM produtos WHERE id=?";
$stmt=$pdo->prepare($sql);
$stmt->execute([$id]);

$produto=$stmt->fetch(PDO::FETCH_ASSOC);

$erro="";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $nome=$_POST["nome"];
    $descricao=$_POST["descricao"];
    $preco=$_POST["preco"];
    $estoque=$_POST["estoque"];

    if($preco<=0){
        $erro="O preço deve ser um número positivo.";
    }

    if(!filter_var($estoque,FILTER_VALIDATE_INT) || $estoque<0){
        $erro="O estoque deve ser um inteiro não negativo.";
    }

    $nomeArquivo=$produto["imagem"];

    if(!empty($_FILES['imagem']['name'])){

        $extensao=pathinfo($_FILES['imagem']['name'],PATHINFO_EXTENSION);

        $permitidos=['jpg','jpeg','png','webp'];

        if(!in_array(strtolower($extensao),$permitidos)){
            $erro="Tipo de imagem não permitido.";
        }else{

            $nomeArquivo='uploads/'.uniqid('prod_').'.'.$extensao;

            move_uploaded_file(
                $_FILES['imagem']['tmp_name'],
                $nomeArquivo
            );
        }
    }

    if(empty($erro)){

        $sql="UPDATE produtos
              SET nome=?,descricao=?,preco=?,estoque=?,imagem=?
              WHERE id=?";

        $stmt=$pdo->prepare($sql);

        $stmt->execute([
            $nome,
            $descricao,
            $preco,
            $estoque,
            $nomeArquivo,
            $id
        ]);

        header("Location: ../../index.php?pagina=produtos");
exit;
        exit;
    }
}

if(!empty($erro)){
    echo "<p>$erro</p>";
}
?>

<h2>Editar Produto</h2>

<form method="POST" enctype="multipart/form-data">

<label>Nome:</label><br>
<input type="text" name="nome" value="<?= $produto['nome'] ?>"><br><br>

<label>Descrição:</label><br>
<input type="text" name="descricao" value="<?= $produto['descricao'] ?>"><br><br>

<label>Preço:</label><br>
<input type="number" step="0.01" name="preco" value="<?= $produto['preco'] ?>"><br><br>

<label>Estoque:</label><br>
<input type="number" name="estoque" value="<?= $produto['estoque'] ?>"><br><br>

<label>Imagem:</label><br>
<input type="file" name="imagem"><br><br>

<button type="submit">Salvar</button>

</form>

</body>
</html>