<?php

function Conectar(){
    $servidor = "localhost";
    $usuario = "root";
    $senha = "";
    $bd = "login";

    $con = new mysqli($servidor, $usuario, $senha, $bd);
    return $con;
}

$conexao = Conectar();

?>