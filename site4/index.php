<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Modal em JS</title>
</head>
<body>

    <button id="open-modal">Abrir</button>

    <div id="fade" class="hide"></div>
    
    <div id="modal" class="hide">
        <div id="modal-header">
            <h2>Beneficíos</h2>
            <button id="close-modal">Fechar</button>
        </div>

        <div id="modal-body">
            <p>Suporte 24h</p>
            <p>Saude</p>
            <p>Estética</p>
            <p>Esporte</p>
            <p>Benefícios</p>
        </div>
    </div>

    <div class="container">
        <div class="box-form">
            <h1>Cadastrar</h1>
            <form action="php/cadastro.php" method="post">
                <div class="form-group-flex">
                    <div class="form-group">
                        <label for="text">Nome</label>
                        <input type="text" placeholder="digite seu nome" name="name">
                    </div>
                    <div class="form-group">
                        <label for="text">Sobrenome</label>
                        <input type="text" placeholder="digite seu sobrenome" name="surname">
                    </div>
                </div>
                    <div class="form-group">
                        <label for="text">Email</label>
                        <input type="email" placeholder="exemplo@gmail.com" class="input-email" name="email">
                    </div>
                <div class="form-group-flex">
                    <div class="form-group">
                        <label for="text">Senha</label>
                        <input type="password" placeholder="senha" name="password">
                    </div>
                    <div class="form-group">
                        <label for="text">Confirme sua senha</label>
                        <input type="password" placeholder="senha" name="confirm-password">
                    </div>
                </div>

                <button name="bt-cadastrar" class="bt-cadastrar">Cadastrar</button>
            </form>
            <a href="">Já tenho uma conta</a>
        </div>
    </div>
    
</body>
</html>
<script src="modal.js"></script>