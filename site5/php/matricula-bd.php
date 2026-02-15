<?php

if (isset($_POST['bt-enviar'])) {
    include "conexao.php";

    $nome = $_POST['nome'];
    $sobrenome = $_POST['sobrenome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $rg = $_POST['rg'];

    // print_r($nome);
    // print_r("<br>");
    // print_r($sobrenome);
    // print_r("<br>");
    // print_r($email);
    // print_r("<br>");
    // print_r($telefone);
    // print_r("<br>");
    // print_r($rg);
    // print_r("<br>");

    $sql = "INSERT INTO pessoa (nome, sobrenome, email, telefone, rg) VALUES ('$nome', '$sobrenome', '$email', '$telefone', '$rg')";
    $cadastro = mysqli_query($conexao, $sql);

    if ($cadastro == "") {

        echo '<script>location.href=("error.php")</script>';

    } else {

        echo '<script>location.href=("../matricula/matriculado.php")</script>';

    }

} else {
    header("location: error.php");
}



?>