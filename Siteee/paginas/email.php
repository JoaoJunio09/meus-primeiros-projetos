<?php
$meu_email = 'sitehugocursos@hotmail.com';
$nome = $_POST['nome'];
$assunto = $_POST['assunto'];
$email = $_POST['email'];
$mensagem = 'Email de '.$nome. "\r\n" .$_POST['mensagem'];


$headers = 'From: '.$email;

mail($meu_email, $assunto, $mensagem, $headers);

?>

<script>
	alert('Email enviado com sucesso!');
</script>

<meta http-equiv="refresh" content="0; url=contatos.php"> 
