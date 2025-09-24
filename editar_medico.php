<?php include('includes/menu.php'); include('conexao.php');

$id = $_GET['id'];
if ($_POST) {
    $stmt = $conn->prepare("UPDATE medico SET nome_medico=?, especialidade=?, CRM=? WHERE id_medico=?");
    $stmt->bind_param("ssii", $_POST['nome_medico'], $_POST['especialidade'], $_POST['CRM'], $id);
    $stmt->execute();
    echo "<p>Atualizado com sucesso!</p>";
}

$dados = $conn->query("SELECT * FROM medico WHERE id_medico=$id")->fetch_assoc();
?>

<div class="container">
    <h2>Editar Médico</h2>
    <form method="post">
        <label>Nome:</label><br>
        <input type="text" name="nome_medico" value="<?= $dados['nome_medico'] ?>"><br>
        <label>Especialidade:</label><br>
        <input type="text" name="especialidade" value="<?= $dados['especialidade'] ?>"><br>
        <label>CRM:</label><br>
        <input type="number" name="CRM" value="<?= $dados['CRM'] ?>"><br><br>
        <input type="submit" value="Salvar Alterações">
    </form>
</div>
