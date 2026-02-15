<?php

function Conectar() {
    $servidor = "localhost";
    $usuario = "root";
    $senha = "";
    $bd = "telnet_fibra";

    $con = new mysqli($servidor, $usuario, $senha, $bd);
    return $con;
}

$conexao = Conectar();

?>