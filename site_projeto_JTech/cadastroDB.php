<?php
if(isset($_POST['btn-cadastro'])) {

    include "conexaoDB.php";

    $nome = $_POST['nome'];
    $sobrenome = $_POST['sobrenome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $conf_senha = $_POST['conf-senha'];
  
    if ($senha != $conf_senha) {
        echo "<script>
                alert('As senhas não se coincidem');   
            </script>";

        echo "<script language='javascript'>window.location='paginas/cadastro.html'; </script>";
    }
    
    $sql = "INSERT INTO usuarios (nome, sobrenome, email, senha) VALUES ('$nome', '$sobrenome', '$email', '$senha')";
    $cadastro = mysqli_query($conexao, $sql);

    if ($cadastro == '') {
        echo "<script>
		    alert('Ocorreu um erro ao cadastrar!');
	    </script> ";
    }
    else {
	    echo "<script language='javascript'>window.location='paginas/cadastroRealizado.html'; </script>";
    }

}
else {
    echo "<script language='javascript'>window.location='paginas/cadastro.html'; </script>";
}

?>