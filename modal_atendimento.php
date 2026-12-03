<?php
include_once 'conexao.php';
include_once 'funcoes.php';

//Buscar cliente
$sqlBuscaClientes = $conexao -> prepare("SELECT id,nome FROM tb_usuarios");
$sqlBuscaClientes -> execute();

$resultadoBuscaClientes = $sqlBuscaClientes -> get_result();

//Buscar Servico
$listaServico = listarServicos($conexao);
//Buscar Status
$listaStatus = listarStatus($conexao);
?>

<!-- ATENDIMENTOS -->
 <section class="modal-fundo oculto" id="modal-atendimento">

    <section class="modal" id="agendar-atendimento">

        <button type="button" id="fechar-modal-atendimento" class="botao-fechar" aria-label="Fechar">
            <i class="bi bi-x-lg"></i>
        </button>

        <h2 class="titulo-modal">AGENDAR ATENDIMENTO</h2>

        <section class="modal-overlay">

            <form action="action.php" method="post">

                <label for="data">Data</label><br>
                <input type="date" id="data" name="data" required>

                <label for="horario">Hora</label><br>
                <input type="time" id="horario" name="horario" required>

                <label for="status">Status Atendimento</label><br>
                <select name="status" id="status" class="select" required>
                    <option value="">Selecione...</option>
                    <?php foreach($listaStatus as $status): ?>
                        <option value="<?php echo htmlspecialchars($status); ?>"><?php echo htmlspecialchars($status); ?></option>
                    <?php endforeach; ?>
                </select>

                <label for="servico">Serviço</label><br>
                <select name="servico" id="servico" class="select" required>
                    <option value="">Selecione...</option>
                    <?php foreach($listaServico as $servico): ?>
                        <option value="<?php echo htmlspecialchars($servico); ?>"><?php echo htmlspecialchars($servico); ?></option>                
                    <?php endforeach; ?>
                </select>

                <label for="nome_cliente">Cliente</label><br>
                <input type="text" id="nomeCliente" name="nome_cliente" readonly>

                <input class="submit" id="botao-salvar-atendimento" type="submit" value="AGENDAR" name="agendar">
            </form>

        </section>

    </section>

</section>