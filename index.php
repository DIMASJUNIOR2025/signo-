
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seu Signo</title>
    <link rel="stylesheet" href="styles.css">
</head>
       
<body>
<?php
/**
 * index.php
 * Página principal da aplicação de consulta de signos zodiacais.
 * Exibe o formulário para o usuário inserir sua data de nascimento.
 */

// Inclui o cabeçalho HTML (estrutura do <head> e navbar)
include('layoutsheader.php');
?>

    <main class="hero-section d-flex align-items-center justify-content-center">

        <!-- Elementos decorativos de fundo -->
        <div class="star star-1">✦</div>
        <div class="star star-2">✧</div>
        <div class="star star-3">✦</div>
        <div class="star star-4">✧</div>
        <div class="star star-5">✦</div>

        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5">

                    <!-- Card principal do formulário -->
                    <div class="card form-card shadow-lg text-center">
                        <div class="card-body p-4 p-md-5">

                            <!-- Ícone e título -->
                            <div class="zodiac-icon mb-3">
                                <i class="bi bi-moon-stars-fill"></i>
                            </div>
                            <h1 class="card-title fw-bold mb-1">Seu Signo</h1>
                            <p class="card-subtitle text-muted mb-4">
                                Informe sua data de nascimento e descubra o que os astros revelam sobre você.
                            </p>

                            <!-- Separador decorativo -->
                            <div class="divider mb-4">
                                <span>✦ ✦ ✦</span>
                            </div>

                            <!--
                                Formulário de consulta.
                                method="POST": os dados são enviados no corpo da requisição (mais seguro).
                                action="show_zodiac_sign.php": página que processará os dados recebidos.
                            -->
                            <form method="POST" action="show_zodiac_sign.php" novalidate>

                                <div class="mb-4 text-start">
                                    <label for="data_nascimento" class="form-label fw-semibold">
                                        <i class="bi bi-calendar-heart me-1 text-accent"></i>
                                        Data de Nascimento
                                    </label>
                                    <!--
                                        Input do tipo "date" (HTML5):
                                        - Exibe um seletor de data nativo no navegador.
                                        - Envia o valor no formato YYYY-MM-DD ao servidor.
                                        - O atributo "required" garante que o campo não seja enviado vazio.
                                        - O atributo "name" define a chave usada em $_POST no PHP.
                                    -->
                                    <input
                                        type="date"
                                        class="form-control form-control-lg"
                                        id="data_nascimento"
                                        name="data_nascimento"
                                        required
                                        max="<?php echo date('Y-m-d'); ?>"
                                    >
                                    <div class="form-text text-muted mt-1">
                                        <i class="bi bi-info-circle me-1"></i>
                                        A data máxima permitida é a de hoje.
                                    </div>
                                </div>

                                <!-- Botão de envio -->
                                <button type="submit" class="btn btn-zodiac btn-lg w-100">
                                    <i class="bi bi-search-heart me-2"></i>
                                    Descobrir Meu Signo
                                </button>

                            </form>

                        </div>
                    </div>
                    <!-- /Card principal -->

                    <!-- Rodapé informativo -->
                    <p class="text-center text-muted small mt-4 mb-0">
                        <i class="bi bi-globe2 me-1"></i>
                        Baseado no calendário astrológico tropical padrão.
                    </p>

                </div>
            </div>
        </div>
    </main>


    <!-- Inclui o rodapé HTML (fechamento e scripts) -->
    <?php include('layouts/footer.php'); ?>

</body>
</html>
