<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Régime Nutricion</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link rel="stylesheet" href="css/style.css">

</head>
<body>
    <div id="fade" class="hide"></div>

    <header class="header">
        <div class="conteudo">
            <h1 class="title-header">Régime Nutricion</h1>

            <nav class="nav" id="nav">
                <ul class="menu">
                    <li class="menu_item"><a href="#" class="menu_link">Inicio</a></li> 
                    <li class="menu_item"><a href="paginas/consulta.php" class="menu_link">Consulta</a></li>
                    <li class="menu_item"><a href="#" class="menu_link">Sobre</a></li>
                </ul>
            </nav>

            <div class="search">
                <label for="searchInput">
                    <i class="bi bi-search"></i>
                </label>
                <input type="text" id="searchInput" placeholder="Buscar">
            </div>
        </div>
    </header>
    <img src="img/banner.png" alt="img-banner" class="img-banner">

    <main class="main">

        <div class="text-dieta-economica">
            <div class="div-text">
                <p>
                    Fazer uma dieta <span class="style-color">econônomica</span> para emagracer é totalmente possível e pode ser
                    bastante eficaz se você focar em escolhas inteligentes. Aqui estão algumas
                    dicas e sugestões para ajudar você a alcançar <span class="style-color">seus objetivos</span> sem gastar muito.
                </p>
            </div>
            <div class="div-icon">
                <i class="bi bi-person-arms-up"></i>
            </div>
        </div>

        <section class="section-principal">
            <h1 class="title-1">Como fazer uma dieta econômica</h1>

            <div class="sec-flex">

                <div class="box-section">
                    <div class="title-box-section">
                        <h2>Planeje suas refeições</h2>
                    </div>
                    <div class="content-box-section">
                        <h2>Faça um plano semanal</h2>
                        <p>
                            Planeje suas refeições para a semana, o que
                            ajuda a evitar compras impulsivas e desperdicío
                            de alimentos.
                        </p>
                        <button id="btn-ver-mais" type="button">Ver mais</button>
                    </div>
                    <div class="content-box-section">
                        <h2>Faça uma lista de compras</h2>
                        <p>
                            Baseada no planejamento, para garantir que
                            você compre apenas o que realmente precisa.
                        </p>
                        <button id="btn-ver-mais" type="button">Ver mais</button>
                    </div>
                </div>
    
                <div class="box-section">
                    <div class="title-box-section">
                        <h2>Escolha alimentos nutritivos</h2>
                    </div>
                    <div class="content-box-section">
                        <h2>Leguminosas</h2>
                        <p>
                            Feijão, lentilhas e grão-de-bico são fontes
                            de proteína e fibras, e geralmente são muito
                            econônimicos.
                        </p>
                        <button id="btn-ver-mais" type="button">Ver mais</button>
                    </div>
                    <div class="content-box-section">
                        <h2>Arroz e massas</h2>
                        <p>
                            São baratos e podem ser usados em uma variedade
                            de receitas.
                        </p>
                        <button id="btn-ver-mais" type="button">Ver mais</button>
                    </div>
                </div>
            </div>

        </section>  

        <section class="section-text">
            <div class="flex-row-title-banner">
                <div class="text-flex-row">
                    <h1 class="title-section-text">Ganho de massa Muscular</h1>
                    <p>
                        Ganhar massa muscular com uma dieta econômica é totalmente viável
                        se você fizer escolhas inteligentes e planejar suas refeições de forma 
                        eficiente.
                    </p>
                    <img src="img/cel.png" alt="img-celulares" class="img-eletronicos">
                </div>

                <img src="img/musc.png" alt="img-Musculação" class="img-banner-musculacao">
            </div>

        </section>  

        <section class="section-musculacao"> 
            <div class="content-section">

                <h2>Foque em alimentos ricos em proteínas</h2>

                <div class="grid-p">
                    <p><span class="bold">Ovos.</span> Excelence fonte de proteína</p>
                    <p><span class="bold">Peito de frango.</span> Geralmente mais barato</p>
                    <p><span class="bold">Leguminosas.</span> São boas fontes de proteínas</p>
                    <p><span class="bold">Leite e derivados.</span> Leite, queijo e iorgute</p>
                </div>

            </div>

            <div class="flex-column">
                <div class="box-flex-column">
                    <h2>Cozinhe em grandes quantidades</h2>
                    <p>
                        Prepare grandes porções e congele em porções menores.
                        Isso economiza uma dieta equilibrada e evitar disperdícios.
                    </p>
                </div>
                <div class="box-flex-column">
                    <h2>Suplementos de proteína</h2>
                    <p>
                        Se optar por usar suplementos, escolha marcas econônomicas e 
                        use-os com moderação. Alimentos inteiros devem ser a base da 
                        sua dieta.
                    </p>
                </div>
            </div>
            
        </section>

    </main>

    <footer class="footer">

        <div class="div-form">
            <h2>Entre em contato conosco</h2>
            <hr>
            <form class="form">
                <div class="box-form">
                    <label for="nome">Nome</label>
                    <input type="text" id="nome" name="nome"  >
                </div>
                <div class="box-form">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" >
                </div>
                <div class="box-form box-form-textArea">
                    <label for="mensagem">Mensagem</label>
                    <textarea id="mensagem" name="mensagem" rows="5" cols="20"></textarea>
                </div>
                <button id="btn-enviar" type="button">Enviar</button>
                <script src="js/scripts.js"></script>
            </form>     
        </div>

        <div class="div-contato">
            <h2>Trabalho EAMT - Prof. Marilete</h2>
            <div class="box-contato">
                <p>&copy; Desenvolvido / João Junio e Eric</p>
                <p class="tema-p">Dietas econônimas</p>
            </div>
        </div>
        
    </footer>
    
</body>
</html>