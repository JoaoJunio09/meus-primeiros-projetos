s<?php

function Conectar() {
    $servidor = "localhost";
    $usuario = "root";
    $senha = "";
    $bd = "banco_login";

    $con = new mysqli($servidor, $usuario, $senha, $bd);
    return $con;

}

$conexao = Conectar();

?>