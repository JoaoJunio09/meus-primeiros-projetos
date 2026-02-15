<?php


    $meu_email = 'joaojunio818@gmail.com';
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $assuto = $_POST['assunto'];
    $mensagem = 'Email de: '.$nome. "\r\n" .$_POST['mensagem'];

    $headers = 'From: '. $email;

    mail($meu_email, $assunto, $mensagem, $headers);

    echo '<script>location.href=("../suporte/enviado.php")</script>';

?>