<!-- aqui vai PHP -->
 <?php
    require_once __DIR__. '/../../src/database/SerieDAO.php';

    //Aqui vai ter o login

    $dao = new SerieDAO();

    //Controla se é alteração

    $serieEditando = null;
    if(isset($_GET['idserie'])){
        $idEditar = intval($_GET['idserie']);
        if($idEditar > 0 ){
            $s = new Serie();
            $s->idserie = $idEditar;
            $resultado = $dao->list($s);
            $serieEditando = $resultado[0]; 
        }
    }

    //controla o formulario
    $modoEdicao = $serieEditando != null;
    $acaoFormulario = $modoEdicao ? 'alterar' : 'inserir';
    $v_nome = $modoEdicao ? $serieEditando->nomeserie : '';
    $v_streaming = $modoEdicao ? $serieEditando->streaming : '';
    $v_genero = $modoEdicao ? $serieEditando->genero : '';
    $v_idserie = $modoEdicao ? intval($serieEditando->idserie) : '';
    ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StreamVault — Minhas Séries</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

    <!-- ── Cabeçalho ──────────────────────────────── -->
    <header class="cabecalho-app">
        <div class="logo-grupo">
            <span class="logo-icone">▶</span>
            <h1>StreamVault</h1>
        </div>
        <a href="../controller/logoutBO.php" class="link-sair">Sair</a>
    </header>

    <main class="container">

        <!-- ── Mensagens de feedback ───────────────── -->
        <!-- aqui vai PHP -->

        <!-- aqui vai PHP -->

        <!-- ── Formulário de cadastro / edição ────── -->
        <section class="painel" id="formulario-serie">
            <h2 class="painel-titulo">
                <!-- aqui vai PHP -->
                 <?php
                    if($modoEdicao):
                 ?>
                    ✏️ Editando Série 
                <?php
                    else:
                ?>
                    + Nova série
                <?php
                    endif;
                ?>
            </h2>

            <form action="../controller/serieBO.php" method="POST">

                <!-- Define a ação: inserir (novo) ou alterar (edição) -->
                <input type="hidden" name="acao" value="<?php echo $acaoFormulario ?>">
                <!-- aqui vai PHP -->

                <!-- ID da série (enviado apenas no modo de edição) -->
                 <?php
                    if ($modoEdicao):
                 ?>
                    <input type="hidden" name="idserie" value="<?php echo $idserie; ?>">

                    <?php
                        endif;
                    ?>
                <!-- aqui vai PHP -->

                <div class="linha-formulario">

                    <div class="campo-grupo">
                        <label for="nome">Nome da Série</label>
                        <!-- aqui vai PHP -->
                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            class="campo-input"
                            placeholder="Ex: Breaking Bad"
                            value=""
                            required>
                    </div>

                    <div class="campo-grupo">
                        <label for="streaming">Streaming</label>
                        <select id="streaming" name="streaming" class="campo-select" required>
                            <!-- aqui vai PHP -->
                            <option value="">Selecione...</option>
                            <option value="NETFLIX">Netflix</option>
                            <option value="DISNEY+">Disney+</option>
                            <option value="PRIME">Prime Video</option>
                            <option value="MAX">HBO Max</option>
                        </select>
                        
                    </div>

                    <div class="campo-grupo">
                        <label for="genero">Gênero</label>
                        <!-- aqui vai PHP -->
                        <input
                            type="text"
                            id="genero"
                            name="genero"
                            class="campo-input"
                            placeholder="Ex: Drama"
                            value="">
                    </div>

                </div>

                <div class="botoes-formulario">
                    <button type="submit" class="botao botao-primario">
                        <!-- aqui vai PHP -->
                         ✓ Salvar Alterações ou + Adicionar Série
                    </button>
                    <!-- aqui vai PHP -->
                     <a href="listaseries.php" class="botao botao-secundario">Cancelar</a>
                </div>

            </form>
        </section>

        <!-- ── Filtros de streaming ────────────────── -->
        <div class="filtros-streaming">
            <a href="listaseries.php" class="botao-filtro">
                <!-- aqui vai PHP -->
                Todas
            </a>
            <a href="?streaming=NETFLIX" class="botao-filtro botao-filtro-netflix">
                <!-- aqui vai PHP -->
                Netflix
            </a>
            <a href="?streaming=DISNEY+" class="botao-filtro botao-filtro-disney">
                <!-- aqui vai PHP -->
                Disney+
            </a>
            <a href="?streaming=PRIME" class="botao-filtro botao-filtro-prime">
                <!-- aqui vai PHP -->
                Prime Video
            </a>
            <a href="?streaming=MAX" class="botao-filtro botao-filtro-hbo">
                <!-- aqui vai PHP -->
                HBO Max
            </a>
        </div>

        <!-- ── Grade de séries ─────────────────────── -->
        <section class="painel">
            <h2 class="painel-titulo">
                Séries Cadastradas
                <span style="color: var(--texto); font-size: .9rem; font-weight: 400; letter-spacing: 0; text-transform: none;">
                    (<!-- aqui vai PHP -->)
                </span>
            </h2>

            <!-- aqui vai PHP -->
            <div class="estado-vazio">
                <div class="icone-vazio">📺</div>
                <p>Nenhuma série cadastrada ainda.</p>
            </div>

            <!-- aqui vai PHP -->
            <div class="grade-series">

                <div class="grade-cabecalho">
                    <div>Série</div>
                    <div>Streaming</div>
                    <div>Gênero</div>
                    <div>Ações</div>
                </div>

                <!-- aqui vai PHP -->
                
                <div class="grade-linha">
                    <div><!-- aqui vai PHP --></div>
                    <div>
                        <span class="badge-streaming"><!-- aqui vai PHP --></span>
                    </div>
                    <div><!-- aqui vai PHP --></div>
                    <div>
                        <div class="coluna-acoes">
                            <!-- aqui vai PHP -->
                            <a href="" class="botao botao-editar">
                                Editar
                            </a>
                            <form action="" method="POST"
                                  onsubmit="return confirmarExclusao()">
                                <input type="hidden" name="acao" value="deletar">
                                <input type="hidden" name="idserie" value="">
                                <!-- aqui vai PHP -->
                                <button type="submit" class="botao botao-perigo">Excluir</button>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- aqui vai PHP -->

            </div>
            <!-- aqui vai PHP -->

        </section>

    </main>

    <script src="js/script.js"></script>
</body>
</html>
