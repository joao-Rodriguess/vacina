<?php include('includes/menu.php'); ?>
<?php include('conexao.php'); ?>

<?php
$id = intval($_GET['id']);
$dados = $conn->query("SELECT * FROM medico WHERE id_medico=$id")->fetch_assoc();

if (!$dados) {
    echo "<div class='alert alert-danger text-center mt-3'>Médico não encontrado.</div>";
    exit;
}

// Atualização no banco
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("UPDATE medico SET nome_medico=?, especialidade=?, CRM=? WHERE id_medico=?");
    $stmt->bind_param("ssii", $_POST['nome_medico'], $_POST['especialidade'], $_POST['CRM'], $id);
    $stmt->execute();

    echo "<div class='alert alert-success text-center mt-3'>
            <i class='bi bi-check-circle me-2'></i>Médico atualizado com sucesso!
          </div>";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Médico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-success shadow">
                <div class="card-header bg-success text-white">
                    <h2 class="h4 mb-0"><i class="bi bi-person-vcard me-2"></i>Editar Médico</h2>
                </div>
                <div class="card-body p-4">
                    <form method="post">
                        <!-- Nome -->
                        <div class="mb-3">
                            <label class="form-label">Nome</label>
                            <input type="text" class="form-control" name="nome_medico" 
                                   value="<?= htmlspecialchars($dados['nome_medico']) ?>" required>
                        </div>

                        <!-- Especialidade -->
                        <div class="mb-3">
                            <label class="form-label">Especialidade</label>
                            <input type="text" class="form-control" name="especialidade" 
                                   value="<?= htmlspecialchars($dados['especialidade']) ?>" required>
                        </div>

                        <!-- CRM -->
                        <div class="mb-4">
                            <label class="form-label">CRM</label>
                            <input type="number" class="form-control" name="CRM" 
                                   value="<?= htmlspecialchars($dados['CRM']) ?>" required>
                        </div>

                        <!-- Botões -->
                        <div class="d-flex justify-content-between">
                            <a href="listar_medicos.php" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i> Voltar
                            </a>
                            <div>
                                <button type="reset" class="btn btn-outline-success me-2">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i> Restaurar
                                </button>
                                <button type="submit" class="btn btn-success">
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>
