<?php

if (isset($_POST['btn-cad'])) {

    include "../conexao/conexao.php";

    $nome = $_POST['nome'];
    $sobrenome = $_POST['sobrenome'];
    $telefone = $_POST['telefone'];

    $sql = "INSERT INTO cadastro (nome, sobrenome, telefone) VALUES ('$nome', '$sobrenome', '$telefone')";
    $cadastro = mysqli_query($conexao, $sql);

    if ($cadastro == '') {
        echo "<script>
            alert('Ocorreu um erro');
        </script>"
    }
    else {
        echo "<script>
        alert('Cadastrado');
    </script>"
    }

}
else {
    
}


?>