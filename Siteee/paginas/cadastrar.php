<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="shortcut icon" type="image/x-icon" href="../imagens/logo.png">
    <link rel="stylesheet" type="text/css" href="../css/cadastro.css">
    <title>TelNet - Fibra | Cadastro</title>
</head>
<body>

	<div class="container">
		<div class="box-form">
			<h2>Cadastre-se</h2>
			<form action="cadastrar_bd.php" method="post">
				<div class="form-group-nome">
					<div class="form-group">
						<label for="text">Nome</label>
						<input type="text" name="nome" placeholder="Informe seu nome" required>
					</div>
					<div class="form-group">
						<label for="text">Sobrenome</label>
						<input type="text" name="sobrenome" placeholder="Informe seu sobrenome" required>
					</div>
				</div>
				
				<div class="form-group">
					<label for="text">Email</label>
					<input type="email" name="email" placeholder="exemplo@gmail.com" class="input-email" required>
				</div>

				<div class="form-group-senha">
					<div class="form-group">
						<label for="text">Crie uma Senha</label>
						<input type="password" name="senha" placeholder="12345678" required>
					</div>
					<div class="form-group">
						<label for="text">Confirme sua Senha</label>
						<input type="password" name="conf-senha" placeholder="12345678" required>
					</div>
				</div>

				<button type="submit" name="bt-cadastrar">Cadastrar</button>

				<hr>

				<div class="box-cad-login">

					<h3>Entrar com</h3>

					<div class="box-cad-login-img">
						<a href=""><img src="../imagens/google.png"></a>
						<a href=""><img src="../imagens/facebook.png"></a>
						<a href=""><img src="../imagens/gmail.png"></a>
					</div>	
				</div>
			</form>
		</div>
	</div>

</body>
</html>
<script type="text/javascript" src="../js/modal-cad.js"></script>