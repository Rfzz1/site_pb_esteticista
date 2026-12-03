<?php 
session_start();
include 'conexao.php';

$sqlBuscaAtendimentosAmanha = $conexao -> prepare("SELECT COUNT(*) AS total_amanha FROM tb_atendimentos WHERE TIMESTAMP(data, horario) >= CURDATE() + INTERVAL 1 DAY AND TIMESTAMP(data, horario) < CURDATE() + INTERVAL 2 DAY");

$sqlBuscaAtendimentosAmanha -> execute();
$atendimentosAmanha = $sqlBuscaAtendimentosAmanha -> get_result();

if ($atendimentosAmanha) {
    $numeroAtendimentos = $atendimentosAmanha -> fetch_assoc();
} else {
    die ("Não encontrado");
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="css/variaveis.css">
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/utilitarios.css">
    <link rel="stylesheet" href="css/logo.css">
    <link rel="stylesheet" href="css/formularios.css">
    <link rel="stylesheet" href="css/botoes.css">
    <link rel="stylesheet" href="css/mensagens.css">
    <link rel="stylesheet" href="css/tabela.css">
    <link rel="stylesheet" href="css/cabecalho.css">
    <link rel="stylesheet" href="css/modal.css">
    <link rel="stylesheet" href="css/gerenciar_clientes.css">
    <link rel="stylesheet" href="css/painel_clientes.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="icon" href="img/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="img/favicon-32.png">
    <link rel="apple-touch-icon" href="img/apple-touch-icon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Clarity+City:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <title>Atendimentos - Priscila Bressan</title>
</head>
<body>

<!-- CONFIRMAÇÃO DE DATA -->
<!-- INTEGRAÇÃO AGENDA -->
<!-- EXIBIÇÃO DE CALENDÁRIO -->

<!-- CABECALHO -->

<section class="cabecalho-conteudo">

    <?php 

        if(isset($_SESSION['usuario_id'])) {
            include "cabecalho.php";
        }
    ?>

<!-- CALENDÁRIO -->

    <section class="conteudo-global">

    <!-- CONFIRMAÇÃO DE DATA -->
    <!-- INTEGRAÇÃO AGENDA -->
    <!-- EXIBIÇÃO DE CALENDÁRIO -->

            <section class="linha-titulo">

                <section>
                    <h1 class="titulo">Atendimentos</h1>
                    <p class="subtitulo-clientes"><?php echo htmlspecialchars(trim($numeroAtendimentos['total_amanha']) ?? "") ?> Atendimentos Amanhã</p>
                </section>

                <button type="button" id="abrir-modal-atendimentos" class="cadastro-cliente-button">
                    <i class="bi bi-calendar-plus"></i>
                    Agendar
                </button>
            </section>

    </section>

</section>

</body>

</html>