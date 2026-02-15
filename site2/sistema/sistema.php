<?php
	session_start();
	if ((!isset ($_SESSION['email']) == true) and (!isset ($_SESSION['senha']) == true)) {

		unset($_SESSION['email']);
		unset($_SESSION['senha']);

		header('location: ../login/login.php');

	} 

	$logado = ($_SESSION['email']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="sistema.css">
	<title>Sistema</title>
</head>
<body>

	<h1>Acessou o Sistema</h1>

	<?php

		echo "<h2>Bem - vindo <u>$logado</u> (Não é $logado?):"; ?> <a href="../sair.php">sair</a>

</body>
</html>