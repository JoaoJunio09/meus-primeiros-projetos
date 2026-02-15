<?php

if(isset($_POST['bt-cadastrar'])) {

    include "../conexao/conexao.php";

    $nome = $_POST['nome']; 
    $sobrenome = $_POST['sobrenome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $conf_senha = $_POST['conf-senha'];

    $sql = "INSERT INTO usuarios (nome, sobrenome, email, senha) VALUES ('$nome', '$sobrenome', '$email', '$senha')";

    $cadastro = mysqli_query($conexao, $sql);

    if ($cadastro == '') {
        echo "<script>
            alert('Ocorreu um erro ao cadastrar');
        </script>";
    } else {
        echo "<script>
            alert('Usuário cadastrado');
        </script>";

        echo "<script language='javascript'>window.location='cadastro.php'</script>";
    }

} else {
    echo "<script language='javascript'>window.location='cadastro.php'</script>";
}


?>

