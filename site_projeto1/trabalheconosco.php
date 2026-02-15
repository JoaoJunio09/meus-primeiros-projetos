<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no, initial-scale=1, minimum-scale=1, maximum-scale=1"> 
	<meta name="viewport" content="fibra, internet, optica">
	<meta name="description" content="barata,fibra optica">
	<link rel="stylesheet" type="text/css" href="css/estiloo.css">
	<link rel="shortcut icon" type="image/x-icon" href="imagens/logo1.jpeg">

	<title>Net Fibra - Trabalhe Conosco</title>
</head>
<body style="background: white">

	<header class="header">
		<div class="conteudo">
			<a href="index.php" class="logo_link"><img src="imagens/logo1.jpeg" class="logo"></a>
			<i class="bi bi-list" id="btn-menu"></i>
			
			<nav class="nav" id="nav">
				<ul class="menu">
					<li class="menu_item"><a href="index.php" class="menu_link">Home</a></li>
					<li class="menu_item"><a href="trabalheconosco.php" class="menu_link select">Trabalhe Conosco</a></li>
					<li class="menu_item"><a href="cadastro/pag_cadastro.php" class="menu_link">Cadastro</a></li>
					<li class="menu_item"><a href="suporte.php" class="menu_link">Suporte</a></li>
					<li class="menu_item"><a href="sobre.php" class="menu_link">Sobre</a></li>
				</ul>
			</nav>
			<a href="login.php" class="icon_login"><i class="bi bi-person-circle"></i></a>
		</div>
	</header>

<main class="conteudo">

	<h1 class="h1_titulo">Quer fazer parte da nossa Equipe?</h1>
	<p class="p_titulo">Trabalhe ao lado do time que mais cresce no Estado de São Paulo</p>

	<section class="container_trab">
		<div class="div_form">

			<form class="form_trab" action="trabalheconosco-bd.php" method="post">
				
				<div class="trab_group">
					<label for="text" class="label_trab_group">Nome*</label>
					<input type="text" name="nome" class="input_trab_group" required>
				</div>
				<div class="trab_group">
					<label for="text" class="label_trab_group">Sobrenome*</label>
					<input type="text" name="sobrenome" class="input_trab_group" required>
				</div>
				<div class="trab_group">
					<label for="text" class="label_trab_group">Telefone*</label>
					<input type="text" name="telefone" class="input_trab_group" required>
				</div>
				<div class="trab_group">
					<label for="text" class="label_trab_group">Email*</label>
					<input type="text" name="email" class="input_trab_group" required>
				</div>

				<div class="trab_group_vaga">
					<label for="text" class="label_trab_group_vaga"><i>Escolha sua vaga!*<i></label>
					<div class="div_group">
						<input type="checkbox" id="atendimento" name="atendimento-ao-cliente" class="checkbox_trab_group">
						<label for="ti" class="label_checkbox_trab_group">Atendimento ao Cliente</label>
					</div>
					<div class="div_group">
						<input type="checkbox" id="atendimento" name="t-i" class="checkbox_trab_group">
						<label for="ti" class="label_checkbox_trab_group">T.I</label>
					</div>
					<div class="div_group">
						<input type="checkbox" id="adm" name="administrativo" class="checkbox_trab_group">
						<label for="adm" class="label_checkbox_trab_group">Administrativo</label>
					</div>
					<div class="div_gropu">
						<input type="checkbox" id="vend" name="vendedor" class="checkbox_trab_group">
						<label for="vend" class="label_checkbox_trab_group">Vendedor</label>
					</div>
					<div class="div_group">
						<input type="checkbox" id="tftth" name="tecnico-ftth" class="checkbox_trab_group">
						<label for="tftth" class="label_checkbox_trab_group">Técnico FTTH</label>
					</div>

					<div class="div_curriculo">
						<label class="label_curriculo">Envie seu curriculo:</label>
						<input type="file" name="curriculo" placeholder="Escolher">
					</div>
				</div>

			</form>

			<button name="bt-trab" class="button_trab">Enviar</button>

			<h2 class="h2_infomais"><strong>Para mais informações:</strong></h2>

			<div class="div_email">
				<img src="imagens/emaill.png" class="img_email">
				<p><a href="https://outlook.live.com/mail/0/?cobrandid=ab0455a0-8d03-46b9-b18b-df2f57b9e44c&nlp=1&RpsCsrfState=778327a7-a4e0-04bb-7c4f-3ee2526aaf00&url=%2fowa%2f0%2f%3fcobrandid%253dab0455a0-8d03-46b9-b18b-df2f57b9e44c%2526nlp%253d1%2526RpsCsrfState%253d778327a7-a4e0-04bb-7c4f-3ee2526aaf00" class="link_email">joaojunio414@gmail.com</a></p>
				<img src="imagens/zap.png" class="img_whatsapp">
				<p><a href="https://chat.whatsapp.com/KtfDz5CtDerF3c2olEtPVI" class="link_email">17-997034070</a></p>
			</div>

		</div>
	</section>


</main>

<footer class="footer" style="background: #111; height: 70px; width: 100%;">
	<p style="text-align: center; color: white; line-height: 65px;">Todos os Direitos Reservados!! Desevolvido/João Junio</p>
</footer>

</body>
</html>
<script type="text/javascript" src="js/scripts.js"></script>