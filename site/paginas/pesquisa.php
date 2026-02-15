<?php

if (isset($_POST['btn-enviar'])) {

    include "../dbConnection.php";

    $serie = $_POST['serie'];
    $avaliacao = $_POST['avaliacao'];

    $sql = "INSERT INTO acesso (serie, avaliacao) VALUES ('$serie', '$avaliacao')";

    $insert = mysqli_query($conexao, $sql);

    if ($serie == 'selecione' || $avaliacao == 'selecione') {
        echo "<script> 
            alert('Prencha corretamente o formulário');
        </script> ";
        echo "<script language='javascript'>window.location='integrantes.html'; </script>";
    }

    if ($insert == '' || $serie == '') {
        echo "<script>
		alert('Ocorreu um erro ao enviar!');
	</script> ";
	}
    else{
        echo "<script>
		alert('Enviado com sucesso!');
	</script> ";
        echo "<script language='javascript'>window.location='integrantes.html'; </script>";
    }

}
else {
    echo "<script language='javascript'>window.location='integrantes.html'; </script>";
}