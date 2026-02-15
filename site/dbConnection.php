<?php
function Conectar(){
	$servidor = "localhost";
	$usuario = "u765060873_joao";
	$senha = "joaoJunio09";
	$bd = "u765060873_lic";

	$con = new mysqli($servidor, $usuario, $senha, $bd);
	return $con;
}
$conexao =  Conectar();
?>