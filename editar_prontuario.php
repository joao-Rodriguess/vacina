<?php include('includes/menu.php'); ?>
<?php include('conexao.php'); ?>

<?php
$id = intval($_GET['id']);
$dados = $conn->query("SELECT * FROM prontuario WHERE id=$id")->fetch_assoc();

if (!$dados) {
    echo "<div class='alert alert-danger text-center mt-3'>Prontuário não encontrado.</div>";
    exit;
}

// Atualização no banco
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("UPDATE prontuario 
        SET id_paciente=?, id_medico=?, data_consulta=?, decricao_sistemas=?, decricao_medico=?, prescricao=?, observacao=? 
        WHERE id=?");
    $stmt->bind_param(
        "iisssssi",
        $_POST['id_paciente'],
        $_POST['id_medico'],
        $_POST['data_consulta'],
        $_POST['decricao_sistemas'],
        $_POST['decricao_medico'],
        $_POST['prescricao'],
        $_POST['observacao'],
        $id
    );
    $stmt->execute();

    echo "<div class='alert alert-success text-center mt-3'>
            <i class='bi bi-check-circle me-2'></i>Prontuário atualizado com sucesso!
          </div>";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Prontuário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <div class="card border-info shadow">
                <div class="card-header bg-info text-dark">
                    <h2 class="h4 mb-0"><i class="bi bi-file-medical me-2"></i>Editar Prontuário</h2>
                </div>
                <div class="card-body p-4">
                    <form method="post">
                        <!-- Paciente -->
                        <div class="mb-3">
                            <label class="form-label">Paciente</label>
                            <select name="id_paciente" class="form-select" required>
                                <?php
                                $result = $conn->query("SELECT * FROM paciente");
                                while ($row = $result->fetch_assoc()) {
                                    $sel = $row['id_paciente'] == $dados['id_paciente'] ? "selected" : "";
                                    echo "<option value='{$row['id_paciente']}' $sel>{$row['nome_paciente']}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Médico -->
                        <div class="mb-3">
                            <label class="form-label">Médico</label>
                            <select name="id_medico" class="form-select" required>
                                <?php
                                $result = $conn->query("SELECT * FROM medico");
                                while ($row = $result->fetch_assoc()) {
                                    $sel = $row['id_medico'] == $dados['id_medico'] ? "selected" : "";
                                    echo "<option value='{$row['id_medico']}' $sel>{$row['nome_medico']}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Data da Consulta -->
                        <div class="mb-3">
                            <label class="form-label">Data da Consulta</label>
                            <input type="date" class="form-control" name="data_consulta" value="<?= htmlspecialchars($dados['data_consulta']) ?>">
                        </div>

                        <!-- Descrição dos Sistemas -->
                        <div class="mb-3">
                            <label class="form-label">Descrição dos Sistemas</label>
                            <textarea class="form-control" name="decricao_sistemas" rows="2"><?= htmlspecialchars($dados['decricao_sistemas']) ?></textarea>
                        </div>

                        <!-- Descrição do Médico -->
                        <div class="mb-3">
                            <label class="form-label">Descrição do Médico</label>
                            <textarea class="form-control" name="decricao_medico" rows="2"><?= htmlspecialchars($dados['decricao_medico']) ?></textarea>
                        </div>

                        <!-- Prescrição -->
                        <div class="mb-3">
                            <label class="form-label">Prescrição</label>
                            <textarea class="form-control" name="prescricao" rows="2"><?= htmlspecialchars($dados['prescricao']) ?></textarea>
                        </div>

                        <!-- Observação -->
                        <div class="mb-4">
                            <label class="form-label">Observação</label>
                            <textarea class="form-control" name="observacao" rows="2"><?= htmlspecialchars($dados['observacao']) ?></textarea>
                        </div>

                        <!-- Botões -->
                        <div class="d-flex justify-content-between">
                            <a href="listar_prontuarios.php" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i> Voltar
                            </a>
                            <div>
                                <button type="reset" class="btn btn-outline-info me-2">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i> Restaurar
                                </button>
                                <button type="submit" class="btn btn-info text-dark">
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
