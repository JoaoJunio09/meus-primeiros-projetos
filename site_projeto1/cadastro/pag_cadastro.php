<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, user-scalsble=no, initial-scale=1, minimum-scale=1, maximum-scale=1"> 
	<meta name="viewport" content="net fibra, internet, fibra optica">
	<meta name="description" content="internet fibra optica barata, internet fibra optica">
	<link rel="stylesheet" type="text/css" href="../css/estiloo.css">

	<link rel="shortcut icon" type="image/x-icon" href="../imagens/logo1.jpeg">

	<title>Net Fibra - Cadastro</title>
</head>
<body style="background: white">

<header class="header">
		<div class="conteudo">
			<a href="index.php" class="logo_link"><img src="../imagens/logo1.jpeg" class="logo"></a>
			<i class="bi bi-list" id="btn-menu"></i>
			
			<nav class="nav" id="nav">
				<ul class="menu">
					<li class="menu_item"><a href="../index.php" class="menu_link">Home</a></li>
					<li class="menu_item"><a href="../trabalheconosco.php" class="menu_link">Trabalhe Conosco</a></li>
					<li class="menu_item"><a href="../cadastro/pag_cadastro.php" class="menu_link select">Cadastro</a></li>
					<li class="menu_item"><a href="../suporte.php" class="menu_link">Suporte</a></li>
					<li class="menu_item"><a href="../sobre.php" class="menu_link">Sobre</a></li>
				</ul>
			</nav>
			<a href="../login.php" class="icon_login"><i class="bi bi-person-circle"></i></a>
		</div>
	</header>    

    <div class="text">
        <h1 class="font_cad h1_cad">Faça seu <mark class="style_h1_cad">Cadastro</mark> para ter acesso os nossos Planos!</h1>
    </div>

<div class="container_cad">

    <div class="row" id="cad1">
        <div class="col-md-6 cadastro">

            <form action="cadastro.php" method="post">

            <div class="form-group">
                <label for="text">Digite seu Nome</label>
                <input type="text" name="nome" id="input_id" placeholder="  nome" required>
            </div>

            <div class="form-group">
                <label for="text">Digite seu Telefone</label>
                <input type="text" name="telefone" id="input_id" placeholder="  __-_________" required>
            </div>

            <div class="form-group">
                <label for="text">Digite seu Email</label>
                <input type="email" name="email" id="input_id" placeholder="  example@gmail.com" required>
            </div>

            <div class="form-group">
                <label for="text">Crie uma Senha</label>
                <input type="password" name="senha" id="input_id" placeholder="  senha123!" required>
            </div>

            <button type="submit" class="button-form" name="bt-usuario">Cadastrar</button>

            </form>

        </div>
    </div>

    <section class="info_cad" id="cad2">
        <div class="img_cad_div">
        <img src="../imagens/net.jpg" alt="Banner" class="img_cad">
        </div>
    </section>

</div>

<br><br>

<footer class="footer" style="background: #363636; height: 70px; width: 100%;">
	<p style="text-align: center; color: white; line-height: 65px;">Todos os Direitos Reservados!! Desevolvido/João Junio</p>
</footer>

</body>
</html>
<script src="../js/scripts.js"></script>