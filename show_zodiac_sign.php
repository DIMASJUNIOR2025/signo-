<?php
/**
 * show_zodiac_sign.php
 * Página de resultado da consulta de signos zodiacais.
 *
 * Responsabilidades:
 *  1. Receber e validar a data de nascimento via $_POST.
 *  2. Carregar os dados dos signos a partir do arquivo XML.
 *  3. Aplicar a lógica de comparação de datas para encontrar o signo correto.
 *  4. Exibir o resultado formatado ao usuário.
 *
 * PONTO DE ATENÇÃO (Lógica de Datas):
 *  O XML armazena apenas Dia e Mês (DD/MM), sem o ano.
 *  O input HTML do tipo "date" envia a data no formato YYYY-MM-DD.
 *  A solução adotada é converter todas as datas para um inteiro numérico
 *  no formato MMDD (ex: 21 de março = 0321), permitindo comparações
 *  aritméticas simples. Um caso especial é tratado para Capricórnio,
 *  cujo período cruza a virada do ano (22/12 a 19/01).
 */

// =========================================================================
// 1. VALIDAÇÃO DA REQUISIÇÃO E DOS DADOS RECEBIDOS
// =========================================================================

// Verifica se a requisição é do tipo POST e se o campo esperado foi enviado.
// Caso contrário, redireciona o usuário de volta para a página inicial.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['data_nascimento'])) {
    header('Location: index.php?error=invalid_request');
    exit();
}

// Recebe e sanitiza a data do formulário (formato: YYYY-MM-DD)
$dataNascimentoStr = trim($_POST['data_nascimento']);

// Cria um objeto DateTime a partir da string recebida.
// DateTime::createFromFormat() é mais seguro que o construtor direto,
// pois valida o formato da string rigorosamente.
$dataNascimento = DateTime::createFromFormat('Y-m-d', $dataNascimentoStr);

// Verifica se a conversão para DateTime foi bem-sucedida.
// Além disso, verifica transbordo de datas não existentes (ex: 30 de fevereiro).
if ($dataNascimento === false) {
    header('Location: index.php');
    exit();
}

// Valida se a data reformatada é igual à original (detecta datas inválidas)
if ($dataNascimento->format('Y-m-d') !== $dataNascimentoStr) {
    header('Location: index.php');
    exit();
}

// Verifica se a data não é futura (validação server-side, reforçando o atributo max do HTML)
if ($dataNascimento->format('Y-m-d') > date('Y-m-d')) {
    header('Location: index.php');
    exit();
}


// =========================================================================
// 2. CARREGAMENTO DO ARQUIVO XML
// =========================================================================

// simplexml_load_file() carrega e parseia o arquivo XML, retornando
// um objeto SimpleXMLElement ou FALSE em caso de falha.
$xmlPath = __DIR__ . '/signos.xml';
$signos = simplexml_load_file($xmlPath);

// Verifica se o XML foi carregado corretamente.
if ($signos === false) {
    // Em uma aplicação de produção, logaria o erro. Aqui, exibimos uma mensagem.
    $errorMessage = file_exists($xmlPath) 
        ? "Erro ao parsear o arquivo XML. Verifique a sintaxe do arquivo signos.xml."
        : "Arquivo de dados não encontrado: signos.xml no diretório " . __DIR__;
    die('<p class="text-danger">Erro crítico: ' . htmlspecialchars($errorMessage) . '</p>');
}


// =========================================================================
// 3. LÓGICA DE COMPARAÇÃO DE DATAS PARA ENCONTRAR O SIGNO
// =========================================================================

/**
 * Converte uma string de data no formato "DD/MM" para um inteiro no
 * formato MMDD (Mês * 100 + Dia). Isso permite comparações aritméticas
 * diretas e eficientes entre datas, sem a necessidade de objetos DateTime.
 *
 * Exemplos:
 *  "21/03"  ->  (03 * 100) + 21  =  321
 *  "22/12"  ->  (12 * 100) + 22  = 1222
 *
 * @param string $data Data no formato "DD/MM"
 * @return int Inteiro no formato MMDD
 * @throws Exception Se o formato da data for inválido
 */
function converterParaMmdd(string $data): int {
    $partes = explode('/', $data);
    
    // Valida se a data foi dividida corretamente em duas partes
    if (count($partes) !== 2) {
        throw new Exception("Formato de data inválido: '{$data}'. Esperado: DD/MM");
    }
    
    $dia = (int)$partes[0];
    $mes = (int)$partes[1];
    
    // Valida se dia e mês estão dentro dos intervalos válidos
    if ($dia < 1 || $dia > 31 || $mes < 1 || $mes > 12) {
        throw new Exception("Data inválida: dia={$dia}, mês={$mes}");
    }
    
    return ($mes * 100) + $dia;
}

// Extrai o Mês e o Dia da data de nascimento do usuário e converte para MMDD.
// Ignoramos o Ano, pois os signos são determinados apenas por Mês e Dia.
$nascimentoMmdd = (int)$dataNascimento->format('md'); // ex: 15 de agosto = 0815

// Variáveis para armazenar o resultado da busca
$signoEncontrado    = null;
$descricaoEncontrada = null;

// Itera sobre cada nó <signo> do objeto XML carregado
foreach ($signos->signo as $signo) {

    try {
        // Converte as datas de início e fim do signo atual para o formato MMDD
        $inicioMmdd = converterParaMmdd((string)$signo->dataInicio);
        $fimMmdd    = converterParaMmdd((string)$signo->dataFim);
    } catch (Exception $e) {
        // Se houver erro na conversão, registra o erro e continua para o próximo signo
        error_log("Erro ao converter datas do XML: " . $e->getMessage());
        continue;
    }

    // =====================================================================
    // CASO ESPECIAL: Capricórnio (22/12 a 19/01)
    // =====================================================================
    // Para a maioria dos signos, dataInicio < dataFim (ex: Áries: 321 < 419).
    // Para Capricórnio, dataInicio (1222) > dataFim (119), pois o período
    // cruza a virada do ano. A condição de pertencimento é diferente:
    // o nascimento é Capricórnio se a data for >= 22/12 OU <= 19/01.
    // =====================================================================
    if ($inicioMmdd > $fimMmdd) {
        // Período que atravessa a virada do ano (ex: Capricórnio)
        // Condição: $nascimentoMmdd está APÓS o início (ex: >= 1222)
        //        OU $nascimentoMmdd está ANTES do fim (ex: <= 119)
        if ($nascimentoMmdd >= $inicioMmdd || $nascimentoMmdd <= $fimMmdd) {
            $signoEncontrado    = (string)$signo->signoNome;
            $descricaoEncontrada = (string)$signo->descricao;
            break; // Para a iteração ao encontrar o signo
        }
    } else {
        // Caso padrão: período dentro do mesmo ano
        // Condição: $nascimentoMmdd está entre o início e o fim (inclusivo)
        if ($nascimentoMmdd >= $inicioMmdd && $nascimentoMmdd <= $fimMmdd) {
            $signoEncontrado    = (string)$signo->signoNome;
            $descricaoEncontrada = (string)$signo->descricao;
            break; // Para a iteração ao encontrar o signo
        }
    }
}

// Formata a data de nascimento para exibição no formato brasileiro (DD/MM/YYYY)
$dataFormatada = $dataNascimento->format('d/m/Y');

// Mapeamento de símbolos Unicode para cada signo
$simbolos = [
    'Áries'      => '♈',
    'Touro'      => '♉',
    'Gêmeos'     => '♊',
    'Câncer'     => '♋',
    'Leão'       => '♌',
    'Virgem'     => '♍',
    'Libra'      => '♎',
    'Escorpião'  => '♏',
    'Sagitário'  => '♐',
    'Capricórnio'=> '♑',
    'Aquário'    => '♒',
    'Peixes'     => '♓',
];

// Recupera o símbolo do signo encontrado (ou usa um padrão se não achar)
$simbolo = ($signoEncontrado !== null && isset($simbolos[$signoEncontrado])) ? $simbolos[$signoEncontrado] : '✦';

// =========================================================================
// 4. EXIBIÇÃO DO RESULTADO (VIEW)
// =========================================================================

// Inclui o cabeçalho HTML
include('layouts/header.php');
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
                <div class="col-12 col-sm-10 col-md-8 col-lg-7 col-xl-6">

                    <?php if ($signoEncontrado !== null): ?>
                        <!-- ================================================ -->
                        <!-- BLOCO DE RESULTADO: Signo encontrado com sucesso  -->
                        <!-- ================================================ -->
                        <div class="card result-card shadow-lg text-center">
                            <div class="card-body p-4 p-md-5">

                                <!-- Símbolo astrológico grande -->
                                <div class="zodiac-symbol mb-2">
                                    <?php echo htmlspecialchars($simbolo); ?>
                                </div>

                                <!-- Subtítulo com a data informada -->
                                <p class="result-date-label mb-1">
                                    <i class="bi bi-calendar-check me-1"></i>
                                    Nascido(a) em
                                    <strong><?php echo htmlspecialchars($dataFormatada); ?></strong>
                                </p>

                                <!-- Badge "Seu signo é" -->
                                <p class="text-muted small mb-2">Seu signo é</p>

                                <!-- Nome do signo em destaque -->
                                <h1 class="sign-name mb-1">
                                    <?php echo htmlspecialchars($signoEncontrado); ?>
                                </h1>

                                <!-- Separador decorativo -->
                                <div class="divider mb-4">
                                    <span>✦ ✦ ✦</span>
                                </div>

                                <!-- Descrição do signo -->
                                <p class="sign-description text-muted">
                                    <?php echo htmlspecialchars($descricaoEncontrada); ?>
                                </p>

                                <!-- Botão de retorno -->
                                <a href="index.php" class="btn btn-zodiac btn-lg mt-3">
                                    <i class="bi bi-arrow-counterclockwise me-2"></i>
                                    Consultar Outro Signo
                                </a>

                            </div>
                        </div>

                    <?php else: ?>
                        <!-- ============================================== -->
                        <!-- BLOCO DE ERRO: Signo não encontrado (fallback) -->
                        <!-- ============================================== -->
                        <div class="card form-card shadow-lg text-center">
                            <div class="card-body p-4 p-md-5">
                                <div class="zodiac-icon text-warning mb-3">
                                    <i class="bi bi-exclamation-triangle-fill"></i>
                                </div>
                                <h2 class="fw-bold mb-3">Signo não encontrado</h2>
                                <p class="text-muted mb-4">
                                    Não foi possível determinar o signo para a data
                                    <strong><?php echo htmlspecialchars($dataFormatada); ?></strong>.
                                    Por favor, verifique a data e tente novamente.
                                </p>
                                <a href="index.php" class="btn btn-zodiac btn-lg">
                                    <i class="bi bi-arrow-counterclockwise me-2"></i>
                                    Tentar Novamente
                                </a>
                            </div>
                        </div>

                    <?php endif; ?>

                </div>
            </div>
        </div>
    </main>


    <!-- Inclui o rodapé HTML (fechamento e scripts) -->
    <?php include('layouts/footer.php'); ?>
