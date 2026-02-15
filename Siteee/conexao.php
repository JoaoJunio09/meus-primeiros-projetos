<?php

function Conectar() {
	$servidor = "localhost";
	$usuario = "root";
	$senha = "";
	$bd = "login_telnet";

	$con = new mysqli($servidor, $usuario, $senha, $bd);
	return $con;

}

$conexao = Conectar();




?>