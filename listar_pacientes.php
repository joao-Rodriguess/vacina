<?php include('includes/menu.php'); include('conexao.php'); ?>

<div class="container">
    <h2>Lista de Pacientes</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>Nome</th>
            <th>CPF</th>
            <th>Nome da Mãe</th>
            <th>Data de Nascimento</th>
            <th>Ações</th>
        </tr>

        <?php
        $res = $conn->query("SELECT * FROM paciente");
        while($row = $res->fetch_assoc()) {
            echo "<tr>
                <td>{$row['nome_paciente']}</td>
                <td>{$row['cpf_paciente']}</td>
                <td>{$row['nome_mae']}</td>
                <td>{$row['data_nascimento']}</td>
                <td><a href='editar_paciente.php?id={$row['id_paciente']}'>Editar</a></td>
            </tr>";
        }
        ?>
