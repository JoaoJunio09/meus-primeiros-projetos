
<?php 

if(isset($_POST['bt-login'])){
	include "conexao.php";

	$email = $_POST['email'];
	$senha = $_POST['senha'];

	$sql = "SELECT * FROM usuarios WHERE email = '$email' AND senha = '$senha' ";

	$result = mysqli_query($conexao, $sql);

	if(mysqli_num_rows($result) > 0){
		echo "<script language='javascript'>window.location='paginas/index.php'; </script>";
	}else{
		echo "<script>
		alert('Usuário ou senha Incorretos');
	</script> ";

	echo "<script language='javascript'>window.location='index.php'; </script>";

	}
}else{
	echo "<script language='javascript'>window.location='index.php'; </script>";
}



 ?>