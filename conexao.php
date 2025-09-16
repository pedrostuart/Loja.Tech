
<?php
$conexao = new PDO("mysql:host=localhost;dbname=lojatech", "root", "");
if (!$conexao) {
    echo "Não deu bom, não conectou";
}