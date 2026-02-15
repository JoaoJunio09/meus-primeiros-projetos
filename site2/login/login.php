<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="login.css">
    <title>Login</title>
</head>
<body>

<a href="../index.php">Voltar</a>

    <div class="container">
        <div class="box-form">
            <h2>Login</h2>
            <form action="login-bd.php" method="post">
                <label for="text">Email</label>
                <br><br>
                <input type="email" name="email" placeholder="email">
                <br><br>
                <label for="text">Senha</label>
                <br><br>
                <input type="password" name="senha" placeholder="senha">
                <br><br>
                <input type="submit" name="bt-login"></input>
            </form>
        </div>
    </div>
    
</body>
</html>