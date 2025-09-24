<?php include('includes/menu.php'); ?>
<?php include('conexao.php'); ?>

<?php
$id = intval($_GET['id']); // Segurança contra SQL Injection

// Se houve POST, atualiza no banco
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("UPDATE paciente 
                            SET nome_paciente=?, cpf_paciente=?, nome_mae=?, data_nascimento=? 
                            WHERE id_paciente=?");
    $stmt->bind_param("ssssi", $_POST['nome_paciente'], $_POST['cpf_paciente'], $_POST['nome_mae'], $_POST['data_nascimento'], $id);
    $stmt->execute();

    echo "<div class='alert alert-success text-center mt-3'>
            <i class='bi bi-check-circle me-2'></i>Paciente atualizado com sucesso!
          </div>";
}

// Busca os dados atuais
$dados = $conn->query("SELECT * FROM paciente WHERE id_paciente=$id")->fetch_assoc();
if (!$dados) {
    echo "<div class='alert alert-danger text-center mt-3'>
            Paciente não encontrado.
          </div>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Paciente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-warning shadow">
                <div class="card-header bg-warning text-dark">
                    <h2 class="h4 mb-0"><i class="bi bi-pencil-square me-2"></i>Editar Paciente</h2>
                </div>
                <div class="card-body p-4">
                    <form method="post" id="editarPacienteForm">
                        <div class="mb-3">
                            <label class="form-label">Nome</label>
                            <input type="text" class="form-control" name="nome_paciente" value="<?= htmlspecialchars($dados['nome_paciente']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">CPF</label>
                            <input type="text" class="form-control" name="cpf_paciente" value="<?= htmlspecialchars($dados['cpf_paciente']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nome da Mãe</label>
                            <input type="text" class="form-control" name="nome_mae" value="<?= htmlspecialchars($dados['nome_mae']) ?>">
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Data de Nascimento</label>
                            <input type="date" class="form-control" name="data_nascimento" value="<?= htmlspecialchars($dados['data_nascimento']) ?>">
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="listar_pacientes.php" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i> Voltar
                            </a>
                            <div>
                                <button type="reset" class="btn btn-outline-warning me-2">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i> Restaurar
                                </button>
                                <button type="submit" class="btn btn-warning text-dark">
                                    <i class="bi bi-save me-1"></i> Salvar Alterações
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
