<!DOCTYPE html>
<html lang="pt-pt">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="assets/css/style.css">
        <title>Dashboard</title>
    </head>
    <body>
        <div class="container">

            <div class="menu">

                <div class="header">
                    <header></header>
                </div>

                <div class="menu-user">
                    <img src="assets/img/beni.JPG">
                    <div class="user-txt">
                        <h2>Benilson Francisco</h2>
                        <p class="admin">Administrador</p>
                    </div>
                </div>

                <div class="opcoes">
                    <h3>Opções disponíveis</h3>
                    <ul>
                        <li><a href="index.php"><button class="bg-active">Dashboard</button></a></li>
                        <li><a href="exibir.php"><button>Clientes</button></a></li>
                        <li><a href="#"><button>Ordens</button></a></li>
                        <li><a href="#"><button>Providers</button></a></li>
                        <li><a href="#"><button>Localizações</button></a></li>
                        <li><a href="#"><button>Inventoria</button></a></li>
                        <li><a href="#"><button>Reportando</button></a></li>
                    </ul>
                </div>
            </div>

            <div class="main">
                <header>
                    <h2>Dashboard</h2>
                    <nav>
                        <ul>
                            <li><a href="#"><img src="assets/img/IMG_5157.PNG" width="20px"></a></li>
                            <li><a href="#"><img src="assets/img/search.png" width="20px"></a></li>
                            <li><a href="#"><img src="assets/img/IMG_5147.PNG" width="20px"></a></li>
                        </ul>
                    </nav>
                </header>

                <main>
                    <div class="line1">
                        <div class="welcome">
                            <div class="wel-txt">
                                <h2>Bem-Vindo <span>Benilson</span></h2>
                                <p>Número de reportagens</p>
                            </div>
                            <strong>107</strong>
                        </div>
                        <div class="active">
                            <div class="act-txt">
                                <h2>Active</h2>
                                <p>Leads/Contactos</p>
                            </div>
                            <strong>297</strong>
                        </div>
                    </div>

                    <div class="line2">
                        <div class="card">
                            <div class="card-txt">
                                <h3>77.13k</h3>
                                <p>Total de carregamentos</p>
                            </div>
                            <button class="azul">% Mudar</button>
                        </div>

                        <div class="card">
                            <div class="card-txt">
                                <h3>3544.12k</h3>
                                <p>Total de pendentes</p>
                            </div>
                            <button class="vermelho">% Mudar</button>
                        </div>

                        <div class="card">
                            <div class="card-txt">
                                <h3>8.372k</h3>
                                <p>Caso Fechado</p>
                            </div>
                            <button class="verde">% Mudar</button>
                        </div>

                        <div class="card">
                            <div class="card-txt">
                                <h3>5.432k</h3>
                                <p>Tarefas Completas</p>
                            </div>
                            <button class="laranja">% Mudar</button>
                        </div>
                    </div>
                </main>
            </div>

        </div>

        <script src="js/script.js" async defer></script>
    </body>
</html>