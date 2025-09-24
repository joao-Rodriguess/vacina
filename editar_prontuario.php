<?php include('includes/menu.php'); include('conexao.php');

$id = $_GET['id'];
$dados = $conn->query("SELECT * FROM prontuario WHERE id=$id")->fetch_assoc();

if ($_POST) {
    $stmt = $conn->prepare("UPDATE prontuario SET id_paciente=?, id_medico=?, data_consulta=?, decricao_sistemas=?, decricao_medico=?, prescricao=?, observacao=? WHERE id=?");
    $stmt->bind_param("iisssssi", $_POST['id_paciente'], $_POST['id_medico'], $_POST['data_consulta'], $_POST['decricao_sistemas'], $_POST['decricao_medico'], $_POST['prescricao'], $_POST['observacao'], $id);
    $stmt->execute();
    echo "<p>Atualizado com sucesso!</p>";
}
?>

<div class="container">
    <h2>Editar Prontuário</h2>
    <form method="post">
        <label>Paciente:</label><br>
        <select name="id_paciente">
            <?php
            $result = $conn->query("SELECT * FROM paciente");
            while ($row = $result->fetch_assoc()) {
                $sel = $row['id_paciente'] == $dados['id_paciente'] ? "selected" : "";
                echo "<option value='{$row['id_paciente']}' $sel>{$row['nome_paciente']}</option>";
            }
            ?>
        </select><br>

        <label>Médico:</label><br>
        <select name="id_medico">
            <?php
            $result = $conn->query("SELECT * FROM medico");
            while ($row = $result->fetch_assoc()) {
                $sel = $row['id_medico'] == $dados['id_medico'] ? "selected" : "";
                echo "<option value='{$row['id_medico']}' $sel>{$row['nome_medico']}</option>";
            }
            ?>