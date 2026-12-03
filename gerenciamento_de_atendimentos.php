<?php 
session_start();
include 'conexao.php';

$sqlBuscaAtendimentosAmanha = $conexao -> prepare("SELECT * FROM tb_atendimentos WHERE")
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atendimentos - Priscila Bressan</title>

    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/cabecalho.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/tabela.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="icon" href="img/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="img/favicon-32.png">
    <link rel="apple-touch-icon" href="img/apple-touch-icon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Clarity+City:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>

<body>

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
                <p class="subtitulo-clientes"><?php //echo htmlspecialchars(trim($numero['clientes']) ?? "") ?> Clientes Cadastrados</p>
            </section>

            <button type="button" id="abrir-modal-cliente" class="cadastro-cliente-button">
                <i class="bi bi-person-plus"></i>
                Cadastrar Cliente
            </button>
        </section>

</section>

</section>

</body>

</html>