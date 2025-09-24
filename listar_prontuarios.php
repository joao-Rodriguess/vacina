<?php include('includes/menu.php'); 
include('conexao.php'); ?>

<div class="container">
    <h2>Lista de Prontuários</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>Paciente</th>
            <th>Médico</th>
            <th>Data Consulta</th>
            <th>Prescrição</th>
            <th>Anexo</th>
            <th>Ações</th>
        </tr>

        <?php
        $res = $conn->query("SELECT p.id, pa.nome_paciente, m.nome_medico, p.data_consulta, p.prescricao, p.anexo FROM prontuario p
                             JOIN paciente pa ON p.id_paciente = pa.id_paciente
                             JOIN medico m ON p.id_medico = m.id_medico");
        while($row = $res->fetch_assoc()) {
            $anexo = $row['anexo'] ? "<a href='{$row['anexo']}' target='_blank'>Ver</a>" : "Nenhum";
            echo "<tr>
                <td>{$row['nome_paciente']}</td>
                <td>{$row['nome_medico']}</td>
                <td>{$row['data_consulta']}</td>
                <td>{$row['prescricao']}</td>
                <td>$anexo</td>
                <td><a href='editar_prontuario.php?id={$row['id']}'>Editar</a></td>
            </tr>";
        }
        ?>
    </table>
</div>
