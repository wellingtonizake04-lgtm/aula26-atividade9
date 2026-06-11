<?php
require_once __DIR__ . "/../../config/database.php";
include __DIR__ . "/../cabecalho.php";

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

    $nomeArquivo="";

    if(!empty($_FILES['imagem']['name'])){

        $extensao=pathinfo($_FILES['imagem']['name'],PATHINFO_EXTENSION);
        $permitidos=['jpg','jpeg','png','webp'];

        if(!in_array(strtolower($extensao),$permitidos)){
            $erro="Tipo de imagem não permitido.";
        }else{

            $nomeArquivo=uniqid('prod_').'.'.$extensao;

            move_uploaded_file(
                $_FILES['imagem']['tmp_name'],
                'uploads/'.$nomeArquivo
            );
        }
    }

    if(empty($erro)){

        $sql="INSERT INTO produtos
        (nome,descricao,preco,estoque,imagem)
        VALUES(?,?,?,?,?)";

        $stmt=$pdo->prepare($sql);

        $stmt->execute([
            $nome,
            $descricao,
            $preco,
            $estoque,
            'uploads/'.$nomeArquivo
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

<h2>Cadastro Produto</h2>

<form method="POST" enctype="multipart/form-data">

<label>Nome:</label><br>
<input type="text" name="nome"><br><br>

<label>Descrição:</label><br>
<input type="text" name="descricao"><br><br>

<label>Preço:</label><br>
<input type="number" step="0.01" name="preco"><br><br>

<label>Estoque:</label><br>
<input type="number" name="estoque"><br><br>

<label>Imagem:</label><br>
<input type="file" name="imagem"><br><br>

<button type="submit">Cadastrar</button>

</form>

</body>
</html>