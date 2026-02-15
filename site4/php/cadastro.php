<?php

if (isset($_POST['bt-cadastrar'])) {
    include "conexao.php";

    $name = $_POST['name'];
    $surname = $_POST['surname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm-password'];

    if ($password != $confirm_password) {
        echo '<script> alert ("As senhas não se coincidem!"); location.href=("cadastro.php")</script>';
    }

    $sql = "INSERT INTO usuarios (nome, sobrenome, email, senha) VALUES ('$name', '$surname', '$email', '$password')";
        $cadastro = mysqli_query($conexao, $sql);

    if ($cadastro == "") {
            echo '<script> alert ("Não foi possível cadastrar!"); location.href=("cadastro.php")</script>';
    } else {
            echo '<script> alert ("Cadastrado!"); location.href=("cadastro.php")</script>';
    }
    
} else {
    header("location: ../index.php");
}



?>