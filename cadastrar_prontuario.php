<?php include('conexao.php');
    include('includes/menu.php'); ?>



<div class="container">
    <h2>Cadastro de Prontuário</h2>
<form action="salvar_anexo.php" method="post" enctype="multipart/form-data">
    <label>Paciente:</label>
    <select name="id_paciente">
        <?php
        $result = $conn->query("SELECT id_paciente, nome_paciente FROM paciente");
        while ($row = $result->fetch_assoc()) {
            echo "<option value='{$row['id_paciente']}'>{$row['nome_paciente']}</option>";
        }
        ?>
    </select><br>

    <label>Médico:</label>
    <select name="id_medico">
        <?php
        $result = $conn->query("SELECT id_medico, nome_medico FROM medico");
        while ($row = $result->fetch_assoc()) {
            echo "<option value='{$row['id_medico']}'>{$row['nome_medico']}</option>";
        }
        ?>
    </select><br>

    <label>Data da Consulta:</label>
    <input type="date" name="data_consulta"><br>

    <label>Descrição dos Sistemas:</label>
    <input type="text" name="decricao_sistemas"><br>

    <label>Descrição do Médico:</label>
    <input type="text" name="decricao_medico"><br>

    <label>Prescrição:</label>
    <input type="text" name="prescricao"><br>

    <label>Observação:</label>
    <input type="text" name="observacao"><br>

    <label>Anexo (PDF, Imagem, etc):</label>
    <input type="file" name="anexo"><br>

    <button type="submit">Salvar Prontuário</button>
</form>

<button onclick="window.location.href='listar_prontuarios.php'"> Ver Prontuários Cadastrados</button>