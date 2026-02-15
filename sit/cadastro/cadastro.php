<?php 
if(isset($_POST['bt-usuario'])){
	
	include "../conexao.php";

	$email = $_POST['email'];
	$telefone = $_POST['telefone'];
	$senha = $_POST['senha'];
	$nome = $_POST['nome'];

	$sql = "INSERT INTO usuarios (nome, telefone, email, senha) VALUES ('$nome','$telefone', '$email', '$senha')";

	$cadastro = mysqli_query($conexao, $sql);

	if($cadastro == ''){
		echo "<script>
		alert('Ocorreu um erro ao cadastrar!');
	</script> ";
	}else{
		echo "<script>
		alert('Usuário Cadastrado!');
	</script> ";

	echo "<script language='javascript'>window.location='pag_cadastro.php'; </script>";
	}


}else{
	echo "<script language='javascript'>window.location='pag_cadastro.php'; </script>";
}



 ?>