<?php
include_once "conexao.php";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nome = $_POST['nome'];

    $insert = $conexao->prepare('INSERT INTO categorias (nome_categoria) VALUES (:nome)');
    $insert->bindParam('nome', $nome);
    if($insert->execute()){
        echo "Cadastrado com sucesso";
    } else { 
        echo "Não foi cadastrado";
    }
}