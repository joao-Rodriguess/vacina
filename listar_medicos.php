<?php include('includes/menu.php'); include('conexao.php'); ?>

<div class ="container">
    <h2>Lista de Médicos</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>Nome</th>
            <th>Especialidade</th>
            <th>CRM</th>
            <th>Ações</th>
        </tr>

        <?php
        $res = $conn->query("SELECT * FROM medico");
        while($row = $res->fetch_assoc()) {
            echo "<tr>
                <td>{$row['nome_medico']}</td>
                <td>{$row['especialidade']}</td>
                <td>{$row['CRM']}</td>
                <td><a href='editar_medico.php?id={$row['id_medico']}'>Editar</a></td>
            </tr>";
        }
        ?>
    </table>

