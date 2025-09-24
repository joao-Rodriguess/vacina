<?php include('includes/menu.php'); ?>
<?php include('conexao.php'); ?>

<div class="container">
    <h2>Cadastro de Paciente</h2>
    <form action="cadastrar_paciente.php" method="post">
        <label>Nome:</label><br>
        <input type="text" name="nome_paciente" required><br>

        <label>CPF:</label><br>
        <input type="text" name="cpf_paciente" required><br>

        <label>Nome da Mãe:</label><br>
        <input type="text" name="nome_mae"><br>

        <label>Data de Nascimento:</label><br>
        <input type="date" name="data_nascimento"><br><br>

        <input type="submit" value="Cadastrar">
    </form>
</div>

<?php
if ($_POST) {
    $stmt = $conn->prepare("INSERT INTO paciente (nome_paciente, cpf_paciente, nome_mae, data_nascimento) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $_POST['nome_paciente'], $_POST['cpf_paciente'], $_POST['nome_mae'], $_POST['data_nascimento']);
    $stmt->execute();

    echo "<p>Paciente cadastrado com sucesso!</p>";
}
?>

<button onclick="window.location.href='listar_pacientes.php'"> Ver Pacientes Cadastrados</button>