<?php

function Conectar(){
    $servidor = "mysql741.umbler.com";
    $usuario = "joaojunio";
    $senha = "joaojunio123";
    $bd = "login_bd";

    $con = new mysqli($servidor, $usuario, $senha, $bd);
    return $con;
}

$conexao = Conectar();

?>