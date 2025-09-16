<?php
//echo '<pre>';
//print_r($_POST);
include_once "conexao.php";

$nome =  $_POST['nome'];
$descricao = $_POST['descricao'];
$valor =  $_POST['valor'];

$foto = $_FILES['foto']['name'];
$tipo = $_FILES['foto']['type'];
$tamanho = $_FILES['foto']['size'];
$temp = $_FILES['foto']['tmp_name'];

$separar = explode('/', $tipo);

$renomear = $nome.$separar[1];
echo "Original ".$tipo."<br>";
echo'Primeira parte: '.$separar[0].' Segunda parte: '.$separar[1];
echo "Nome original: $foto <br>";
echo "Novo nome: $nome <br>";
echo "Novo nome com extensão:". $nome.".".$separar[1]."";
exit;

if(move_uploaded_file($temp, 'imgs/'.$renomear)){
    echo "Foto enviada para o servidor $tipo";
}
//echo '<pre>';
//print_r($_FILES);

/*$novo_produto = [
    'nome' => $nome,
    'descricao'=> $descricao,
    'valor'=> $valor
];
$insert = $conexao->prepare('INSERT INTO produtos (nome, descricao, valor) VALUES (:nome, :descricao, :valor)');
if($insert->execute($novo_produto)){
    header('location: cadastro_produto.php?msg=OK');
} else {
    header('location: cadastro_produto.php?msg=ERRO');
}*/