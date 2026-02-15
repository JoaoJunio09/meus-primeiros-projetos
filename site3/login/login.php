<!DOCTYPE html>
<html lang="pr-BT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../imagens/logo.png">
    <link rel="stylesheet" href="../css/geral.css">
    <link rel="stylesheet" href="../css/login.css">
    <title>TelNet Fibra | Login</title>
</head>
<body>
    
    <div class="container">
        <div class="box-form">
            <h2>Login</h2>
            <form action="login-bd.php" method="post">
                <div class="form-group">
                    <label for="text">Email</label>
                    <input type="email" placeholder="exemplo@gmail.com" name="email">
                </div>
                <div class="form-group">
                    <label for="text">Senha</label>
                    <input type="password" placeholder="12345678" name="senha">
                </div>

                <button type="submit" name="bt-login">Login</button>
            </form>
        </div>
    </div>
    
</body>
</html>