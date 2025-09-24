<?php include('includes/menu.php'); ?>
<?php include('conexao.php'); ?>

<div class="container">
    <h2>Cadastro de Médico</h2>
    <form action="cadastrar_medico.php" method="post">
        <label>Nome:</label><br>
        <input type="text" name="nome_medico" required><br>

        <label>Especialidade:</label><br>
        <input type="text" name="especialidade"><br>

        <label>CRM:</label><br>
        <input type="number" name="CRM"><br><br>

        <input type="submit" value="Cadastrar">
    </form>
</div>

<?php
if ($_POST) {
    $stmt = $conn->prepare("INSERT INTO medico (nome_medico, especialidade, CRM) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $_POST['nome_medico'], $_POST['especialidade'], $_POST['CRM']);
    $stmt->execute();

    echo "<p>Médico cadastrado com sucesso!</p>";
}
?>

<button onclick="window.location.href='listar_medicos.php'"> Ver Médicos Cadastrados</button>