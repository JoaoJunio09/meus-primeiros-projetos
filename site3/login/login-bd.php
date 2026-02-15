<?php
session_start();
if (isset($_POST['bt-login']) && !empty($_POST['email']) && !empty($_POST['email'])) {

    include "../conexao/conexao.php";

    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE email = '$email' AND senha = '$senha'";
    $result = $conexao->query($sql);

    if (mysqli_num_rows($result) < 1) {

        unset($_SESSION['email']);
        unset($_SESSION['senha']);

        header('location: login.php');

    } else {

        $_SESSION['email'] = $email;
        $_SESSION['senha'] = $senha;

        header('location: ../sistema/sistema.php');
    }


} else {
    header('location: login.php');
}





?>