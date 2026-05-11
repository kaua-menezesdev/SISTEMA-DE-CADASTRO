<?php

include 'conexao.php';

$id = $_POST['id'] ?? '';
$nome = $_POST['nome'];
$email = $_POST['email'];

if($id == ''){

    $sql = $db->prepare("
        INSERT INTO usuarios(nome, email)
        VALUES(:nome, :email)
    ");

}else{

    $sql = $db->prepare("
        UPDATE usuarios
        SET nome = :nome, email = :email
        WHERE id = :id
    ");

    $sql->bindValue(':id', $id);

}

$sql->bindValue(':nome', $nome);
$sql->bindValue(':email', $email);

$sql->execute();