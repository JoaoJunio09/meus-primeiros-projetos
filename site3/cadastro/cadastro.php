<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="shortcut icon" type="image/x-icon" href="../imagens/logo.png">
	<link rel="stylesheet" type="text/css" href="../css/indexxx.css">
	<link rel="stylesheet" type="text/css" href="../css/cadastro.css">
	<title>TelNet Fibra | Cadastro</title>
</head>
<body>

<header class="header">
        <div class="conteudo">
            <a href="../index.php"><img src="../imagens/logo.png" alt=""></a>
            <a href="../index.php"><h1 class="icon-h1-logo">TelNet Fibra</h1></a>

            <img src="../imagens/menu.png" alt="menu" class="icon-menu" id="btn-menu">
            <nav class="nav" id="nav">
                <ul class="menu">
                    <li class="menu_item"><a href="../index.php" class="menu_link">Home</a></li>
                    <li class="menu_item"><a href="../login/login.php" class="menu_link">Login</a></li>
                    <li class="menu_item"><a href="../paginas/trab_conosco.php" class="menu_link">Trabalhe conosco</a></li>
                    <li class="menu_item"><a href="cadastro.php" class="menu_link">Cadastro</a></li>
                </ul>
            </nav>
        </div>
    </header>>
    </header>

	<div class="container">
		<div class="box-form">
		<h2>Cadastro</h2>
			<form action="cadastro-bd.php" method="post">
				
				<div class="form-group-flex">
					<div class="form-group">
						<label for="text">Nome</label>
						<input type="text" placeholder="digite seu nome" name="nome">
					</div>
					<div class="form-group">
						<label for="text">Sobrenome</label>
						<input type="text" placeholder="digite seu sobrenome" name="sobrenome">
					</div>
				</div>

				<div class="form-group">
					<label for="text">Email</label>
					<input type="email" placeholder="exemplo@gmail.com" name="email" class="input-email">
				</div>

				<div class="form-group-flex">
					<div class="form-group">
						<label for="text">Crie uma senha</label>
						<input type="password" placeholder="12345678" name="senha">
					</div>
					<div class="form-group">
						<label for="text">Confirme sua senha</label>
						<input type="password" placeholder="12345678" name="conf-senha">
					</div>
				</div>

				<button name="bt-cadastrar">Cadastrar</button>
			</form>

			<hr class="hr-b">

			<h2>Entrar com</h2>

			<div class="d-img-enter">
				<a href=""><img src="../imagens/google.png" alt="img-google"></a>
				<a href=""><img src="../imagens/facebook.png" alt="img-facebook"></a>
				<a href=""><img src="../imagens/gmail.png" alt="img-gmail"></a>
			</div>

			<a href="../login/login.php" class="a-cont">Ja tenho uma conta</a>

		</div>
	</div>

	

</body>
</html>
<script type="text/javascript" src="../js/menu.js"></script>