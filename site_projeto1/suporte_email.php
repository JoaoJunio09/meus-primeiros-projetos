<?php 

$meu_email = 'joaojunio414@gmail.com';
$email = $_POST['email'];
$nome = $_POST['nome'];
$assunto = $_POST['assunto'];
$mensagem = $_POST['mensagem'];

$headers = 'from: ' .$email;

mail($meu_email, $nome, $mensagem);

?>

<script>
	alert('Email enviado com sucesso!');
</script>

<meta http-equiv="refresh" content="0; url=suporte.php">