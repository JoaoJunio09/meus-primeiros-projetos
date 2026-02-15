<?php

function Conectar() {
    $servidor = "localhost";
    $usuario = "root";
    $senha = "";
    $bd = "base_dados";

    $con = new mysqli($servidor, $usuario, $senha, $bd);
    return $con;
}

$conexao = Conectar();

?>