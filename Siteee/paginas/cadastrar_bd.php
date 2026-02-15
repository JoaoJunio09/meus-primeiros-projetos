<?php

if (isset($_POST['bt-cadastrar'])) {

	include "../conexao.php";

	$nome = $_POST['nome'];
	$sobrenome = $_POST['sobrenome'];
	$email = $_POST['email'];
	$senha = $_POST['senha'];
	$conf_senha = $_POST['conf-senha'];

	if ($senha != $conf_senha) {
		echo "<script>

			alert('as senhas não se coincidem')

		</script>";

		echo "<script language='javascript'>window.location='cadastrar.php'; </script>";
	}

	$sql = "INSERT INTO usuario (nome, sobrenome, email, senha) VALUES ('$nome', '$sobrenome', '$email', '$senha')";

	$cadastro = mysqli_query($conexao, $sql);

	if($cadastro == '') {
		echo "<script>
		alert('Ocorreu um erro ao cadastrar!');
	</script> ";
	} else {
		echo "<script>
		alert('Cadastrado');
	</script> ";

	echo "<script language='javascript'>window.location='../usuario/usuario.php'</script>";
	}

} else {
	echo "<script language='javascript'>window.location='cadastrar.php'</script>";
}

?>