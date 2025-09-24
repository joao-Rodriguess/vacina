<?php include('includes/menu.php'); include('conexao.php');

$id = $_GET['id'];
if ($_POST) {
    $stmt = $conn->prepare("UPDATE paciente SET nome_paciente=?, cpf_paciente=?, nome_mae=?, data_nascimento=? WHERE id_paciente=?");
    $stmt->bind_param("ssssi", $_POST['nome_paciente'], $_POST['cpf_paciente'], $_POST['nome_mae'], $_POST['data_nascimento'], $id);
    $stmt->execute();
    echo "<p>Atualizado com sucesso!</p>";
}

$dados = $conn->query("SELECT * FROM paciente WHERE id_paciente=$id")->fetch_assoc();
?>

<div class="container">
    <h2>Editar Paciente</h2>
    <form method="post">
        <label>Nome:</label><br>
        <input type="text" name="nome_paciente" value="<?= $dados['nome_paciente'] ?>"><br>
        <label>CPF:</label><br>
        <input type="text" name="cpf_paciente" value="<?= $dados['cpf_paciente'] ?>"><br>
        <label>Nome da Mãe:</label><br>
        <input type="text" name="nome_mae" value="<?= $dados['nome_mae'] ?>"><br>
        <label>Data Nascimento:</label><br>
        <input type="date" name="data_nascimento" value="<?= $dados['data_nascimento'] ?>"><br><br>
        <input type="submit" value="Salvar Alterações">
    </form>
</div>
