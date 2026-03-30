<?php


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../view/css/estilo.css" rel="stylesheet">
    <title>Calculadoras - Recalcula</title>
</head>


<body>

    <header>
    <h1 class="logo"><nav><a href="index.php">Recalcula</a></nav></h1>
        <button onclick="document.getElementById('menu').classList.add('aberto')">☰</button>
    </header>

    <div id="menu">
        <button onclick="document.getElementById('menu').classList.remove('aberto')">✕ Fechar</button>
        <a href="calc.php">Calculadoras</a>
        <a href="decimo.php">Décimo Terceiro</a>
        <a href="fgts.php">FGTS</a>
        <a href="inss.php">INSS</a>
        <a href="horaextra.php">Hora Extra</a>
        <a href="bolsafam.php">Bolsa Família</a>
        <a href="usuariopag.php">Visualizar Usuário</a>
        <a href="../controller/logoutBO.php">Sair</a>
    </div>

    <section id="servicos" class="servicos">
        <h2>Escolha a sua calculadora</h2>
        <div class="grade-servicos">

        <form id="formLogin" action="bolsafamilia.php"
            method="post">
            <div class="card">
                <div class="icone">👨‍👩‍👧‍👦</div>
                <h3>Bolsa Família</h3>
                <p>Auxílio financeiro para famílias vulneráveis</p>
                <div class="grupo-input">
                    <button type="submit"
                        class="botao2">Calcular</button>
                </div>
                </div>
        </form>

            <div class="card">
                <form id="formLogin" action="decimo.php"
                    method="post">
                    <div class="icone">💳</div>
                    <h3>Décimo terceiro</h3>
                    <p>Benefício que assegura uma parcela adicional de
                        pagamento</p>
                    <div class="grupo-input">
                        <button type="submit" class="botao2">Calcular</button>
                    </div>
                </form>
            </div>


            <form id="formLogin" action="fgts.php" method="post">
                <div class="card">
                    <div class="icone">💵</div>
                    <h3>FGTS</h3>
                    <p>Fundo de Garantia por Tempo de Serviço</p>
                    <div class="grupo-input">
                        <button type="submit" class="botao2">Calcular</button>
                    </div>
            </form>
        </div>

        <form id="formLogin" action="horaextra.php"
            method="post">
            <div class="card">
                <div class="icone">🕰️</div>
                <h3>Hora Extra</h3>
                <p>Tempo laborada além da jornada diária de
                    trabalho</p>
                <div class="grupo-input">
                    <button type="submit"
                        class="botao2">Calcular</button>
                </div>
        </form>
        </div>

        <form id="formLogin" action="inss.php" method="post">
            <div class="card">
                <div class="icone">👴</div>
                <h3>INSS</h3>
                <p>Instituto Nacional do Seguro Social</p>
                <div class="grupo-input">
                    <button type="submit" class="botao2">Calcular</button>
                </div>
        </form>
        </div>
        



        <form id="formLogin" action="historicocalc.php"
            method="post">
            <div class="card">
                <div class="icone">📆</div>
                <h3>Histórico</h3>
                <p>Histórico de cálculos</p>
                <div class="grupo-input">
                    <button type="submit"
                        class="botao2">Conferir</button>
                </div>
        </form>

        
        </div>
    </section>
</body>
<footer>
    <p>Recalcula</p>
</footer>

</html>