<?php

if(isset($_POST['bt-cadastrar'])) {

    include "../conexao/conexao.php";

    $nome = $_POST['nome'];
    $sobrenome = $_POST['sobrenome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $conf_senha = $_POST['conf-senha'];

    if ($senha != $conf_senha) {
        echo '<script> alert ("As senhas não se coincidem"!"); location.href=("cadastro.php")</script>';
    }

    $sql = "INSERT INTO usuarios (nome, sobrenome, email, senha) VALUES ('$nome', '$sobrenome', '$email', '$senha')";

    $cadastro = mysqli_query($conexao, $sql);

    if ($cadastro == '' || $email == '' || $senha == '' || $nome == '') {
        echo '<script> alert ("Impossível Cadastrar!"); location.href=("cadastro.php")</script>';

    } else {
        echo '<script> alert ("Cadastrado!"); location.href=("cadastro.php")</script>';
    }

} else {
    header("location: cadastro.php");
}



?>