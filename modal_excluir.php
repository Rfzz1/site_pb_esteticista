<!-- CONTEÚDO PRINCIPAL -->

<!-- EXCLUIR -->

<section class="modal-fundo oculto" id="modal-excluir-cliente">

    <section class="modal" id="excluir-cliente">

        <button type="button" id="fechar-modal-excluir-cliente" class="botao-fechar" aria-label="Fechar">
            <i class="bi bi-x-lg"></i>
        </button>

        <h2 class="titulo-modal">EXCLUIR CLIENTE</h2>

        <section class="mensagem-excluir">
            <p>Tem certeza que deseja excluir <strong id="excluir-cliente-nome"></strong>? Essa ação não pode ser desfeita.</p>
        </section>

        <section class="modal-overlay">

            <form action="action.php" method="post">

                <input type="hidden" id="excluir-id" name="id_usuario">

                <section class="botoes-cliente">
                    <button type="button" id="botao-cancelar-exclusao">CANCELAR</button>
                    <input class="submit" id="botao-excluir-cliente" type="submit" value="EXCLUIR" name="excluir">
                </section>
            </form>

        </section>

    </section>

</section>