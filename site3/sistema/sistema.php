<?php
    session_start();
    if ((!isset ($_SESSION['email']) == true) and (!isset ($_SESSION['senha']) == true)) {

        unset($_SESSION['email']);
        unset($_SESSION['senha']);

        header('location: ../login/login.php');

    } 

    $logado = ($_SESSION['email']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="shortcut icon" href="../imagens/logo.png">
    <link rel="stylesheet" href="../css/sistema.css">
    <title>TelNet FIbra | Cliente</title>
</head>
<body>

    <header class="header">
        <div class="conteudo">
            <a href="../index.php"><img src="../imagens/user.png" alt=""></a>
            <a href="../index.php"><h1 class="icon-h1-logo">TelNet Fibra</h1></a>

            <img src="imagens/menu.png" alt="menu" class="icon-menu" id="btn-menu">
            <nav class="nav" id="nav">
                <ul class="menu">
                    <li class="menu_item"><a href="sair.php" class="menu_link">Sair</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="header-cima">
        <?php echo "<h1>Olá, <b>$logado !</b></h1>";?>
    </div>


    
</body>
</html>