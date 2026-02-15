<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no, initial-scale=1, minimum-scale=1, maximum-scale=1"> 
	<meta name="viewport" content="fibra, internet, optica">
	<meta name="description" content="barata,fibra optica">
	<link rel="stylesheet" type="text/css" href="css/estiloo.css">
	<link rel="shortcut icon" type="image/x-icon" href="imagens/logo1.jpeg">

	<title>Net Fibra - Suporte</title>
</head>
<body style="background: white">

	<header class="header">
		<div class="conteudo">
			<a href="index.php" class="logo_link"><img src="imagens/logo1.jpeg" class="logo"></a>
			<i class="bi bi-list" id="btn-menu"></i>
			
			<nav class="nav" id="nav">
				<ul class="menu">
					<li class="menu_item"><a href="index.php" class="menu_link">Home</a></li>
					<li class="menu_item"><a href="trabalheconosco.php" class="menu_link">Trabalhe Conosco</a></li>
					<li class="menu_item"><a href="cadastro/pag_cadastro.php" class="menu_link">Cadastro</a></li>
					<li class="menu_item"><a href="suporte.php" class="menu_link select">Suporte</a></li>
					<li class="menu_item"><a href="sobre.php" class="menu_link">Sobre</a></li>
				</ul>
			</nav>
			<a href="login.php" class="icon_login"><i class="bi bi-person-circle"></i></a>
		</div>
	</header>



	<div class="problem">
		<h1>Está enfrentando algum Problema ou tem alguma dúvida?</h1>
		<p>Entre em contato conosco para solucionarmos seu problema!</p>
	</div>


<div class="container_suporte">

		<div id="suporte1">
			<form action="suporte_email.php" method="post" class="form_suporte">

				<div class="suporte_group">
					<label for="text" class="label_suporte">Qual seu Nome?</label>
					<input type="text" name="nome" placeholder="  nome" class="input_suporte" required>
				</div>

				<div class="suporte_group">
					<label for="text" class="label_suporte">Qual seu Email?</label>
					<input type="text" name="email" placeholder="  examplo@gmail.com" class="input_suporte" required>
				</div>

				<div class="suporte_group">
					<label for="text" class="label_suporte">Qual o Assunto?</label>
					<input type="text" name="assunto" placeholder="  assunto" class="input_suporte" required>
				</div>

				<div class="suporte_group">
					<label for="text" class="label_suporte">Mensagem</label>
					<textarea rows="6" required name="mensagem"></textarea>
				</div>

				<button type="submit" class="button_suporte" name="bt-suporte">Enviar</button>

			</form>
		</div>

		<div id="suporte2">
			<img src="imagens/suporte.jpg" class="img_suporte">
		</div>

</div>





<footer class="footer" style="background: #363636; height: 70px; width: 100%;">
	<p style="text-align: center; color: white; line-height: 65px;">Todos os Direitos Reservados!! Desevolvido/João Junio</p>
</footer>

</body>
</html>
<script type="text/javascript" src="js/scripts.js"></script>