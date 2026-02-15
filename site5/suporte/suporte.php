<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="shoortcut icon" href="../imagens/logo01.png">
    <link rel="stylesheet" href="../css/indexxx.css">
    <link rel="stylesheet" href="../css/suportee.css">
    <title>Strong Fit | Suporte</title>
</head>
<body>

    <header class="header">
        <div class="conteudo">
            <a href="../index.php"><img src="../imagens/logo01.png" alt="image-saopaulo" class="logo"></a>
            <a href="../index.php"><h1 class="logo-h1">Strong Fit</h1></a>

            <img src="../imagens/main-menu.png" alt="menu" class="icon-menu" id="btn-menu">
            <nav class="nav" id="nav">
                <ul class="menu">
                    <li class="menu_item"><a href="../index.php" class="menu_link">Início</a></li>
                    <li class="menu_item"><a href="../matricula/matricula.php" class="menu_link">Matrícula</a></li>
                    <li class="menu_item"><a href="../index.php" class="menu_link">Planos</a></li>
                    <li class="menu_item"><a href="suporte.php" class="menu_link">Suporte</a></li>
                </ul>
            </nav>          
        </div>
    </header>

    <div class="container">
        <div class="titulo">
            <h1 class="h1-titulo">Está enfrentando problemas?</h1>
            <p class="p-titulo">Entre em contato com a nossa <span class="style-equipe"><strong>equipe!</strong></span></p>
            <img src="../imagens/logo01.png" alt="" class="logo-suporte">
        </div>

        <h2 class="h2-titulo">Suporte</h2>

        <div class="box-container">
        <div classs="box-form">
            <form action="../php/suporte-bd.php" method="post">
                <div class="form-group-flex">
                <div class="form-group">
                    <label for="text">Nome</label>
                    <input type="text" placeholder="digite seu nome">
                </div>
                <div class="form-group">
                    <label for="text">Email</label>
                    <input type="emmail" placeholder="exemplo@gmail.com">
                </div>
                </div>
                <div class="form-group">
                    <label for="text">Assunto</label>
                    <input type="text" class="input-assunto">
                </div>
                <div class="form-group">
                    <label for="text">Mensagem</label>
                    <textarea name="" id="" rows="5"></textarea>
                </div>

                <button class="btn-enviar-suporte" name="bt-suporte">Enviar</button>
            </form>
        </div>
        </div>
    </div>

    <footer>

<h2>Strong Fit - Academia</h2>

<div class="localizacao">
    <i class="bi bi-geo-alt"></i>
    <p>Rua Albino Salvioni, 353 - Sebastianópolis do sul/SP</p>
</div>

<div class="container-footer">
    <div class="box-footer">

        <ul class="ul-social">
            <a href="#">
                <li style="--cor1: #09c5ff; --cor2: #0986ff;" class="li-social">
                    <span class="icon"><i class="bi bi-facebook"></i></span>
                    <span class="text">Facebook</span>
                </li>
            </a>
            <a href="#">
                <li style="--cor1: #fb3997; --cor2: #fecf12;" class="li-social">
                    <span class="icon"><i class="bi bi-instagram"></i></span>
                    <span class="text">Instagram</span>
                </li>
            </a>
            <a href="#">
                <li style="--cor1: #43fe84; --cor2: #2dbc5d;" class="li-social">
                    <span class="icon"><i class="bi bi-whatsapp"></i></span>
                    <span class="text">Whatsapp</span>
                </li>
            </a>
            <a href="#">
                <li style="--cor1: #d52f2f; --cor2: #850606;" class="li-social">
                    <span class="icon"><i class="bi bi-youtube"></i></span>
                    <span class="text">Youtube</span>
                </li>
            </a>
        </ul>
    </div>

    <div class="box-footer">
        <h3 class="h3-info-contato">Mais informações de contato:</h3>
        <div class="email-social">
            <i class="bi bi-envelope"></i>
            <p><a href="" class="a-email-social">joaojunio414@gmmail.com</a></p>
        </div>
        <div class="email-social">
            <i class="bi bi-envelope"></i>
            <p><a href="" class="a-email-social">joaojunio818@hotmail.com</a></p>
        </div>
        <br>
        <h3 class="h3-info-contato">Mais sobre a Empresa:</h3>
        <div class="email-social">
            <p class="a-email-social">Temos como objetivo entregar a maior e melhor experência ao usúario, a partir do nosso comprometidomento e dedicação com o mesmo!</p>
        </div>
        <div class="email-social">
            <h2 class="h2-email-social">Desenvolvido por/Dev João Junio</h2>
        </div>
    </div>
</div>

</footer>

</body>
</html>
<script src="../js/menu.js"></script>