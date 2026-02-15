<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="cadastro.css">
    <title>Cadastrar</title>
</head>
<body>

<a href="../index.php">Voltar</a>

    <div class="container">
        <div class="box-form">
            <h2>Cadastre-se</h2>
            <form action="cadastro-bd.php" method="post">

            <div class="form-group-flex">
                <div class="form-group">
                    <label for="text">Nome</label>
                    <input type="text" name="nome" placeholder="digite seu nome">
                </div>
                <div class="form-group">
                    <label for="text">Sobrenome</label>
                    <input type="text" name="sobrenome" placeholder="digite seu sobrenome">
                </div>
            </div>
                
                <div class="form-group">
                    <label for="text">Email</label>
                    <input type="text" name="email" placeholder="exemplo@gmail.com">
                </div>

            <div class="form-group-flex">
                <div class="form-group">
                    <label for="text">Senha</label>
                    <input type="password" name="senha" placeholder="12345678">
                </div>
                <div class="form-group">
                    <label for="text">Confirme sua Senha</label>
                    <input type="password" name="conf-senha" placeholder="12345678">
                </div>
            </div>

            <button name="bt-cadastrar">Enviar</button>
      
            </form>     
        </div>
    </div>
    
</body>
</html>