<?php include('conexao.php'); ?>
<?php include('includes/menu.php'); ?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Prontuário</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h2 class="h4 mb-0"><i class="bi bi-file-earmark-plus me-2"></i>Cadastro de Prontuário</h2>
                    </div>
                    <div class="card-body p-4">
                        <!-- Alerta de sucesso/erro -->
                        <div id="alertContainer"></div>

                        <form id="prontuarioForm" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="id_paciente" class="form-label">Paciente <span class="text-danger">*</span></label>
                                <select class="form-select" id="id_paciente" name="id_paciente" required>
                                    <option value="">Selecione um paciente</option>
                                    <?php
                                    $result = $conn->query("SELECT id_paciente, nome_paciente FROM paciente");
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<option value='{$row['id_paciente']}'>{$row['nome_paciente']}</option>";
                                    }
                                    ?>
                                </select>
                                <div class="invalid-feedback">Selecione um paciente.</div>
                            </div>

                            <div class="mb-3">
                                <label for="id_medico" class="form-label">Médico <span class="text-danger">*</span></label>
                                <select class="form-select" id="id_medico" name="id_medico" required>
                                    <option value="">Selecione um médico</option>
                                    <?php
                                    $result = $conn->query("SELECT id_medico, nome_medico FROM medico");
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<option value='{$row['id_medico']}'>{$row['nome_medico']}</option>";
                                    }
                                    ?>
                                </select>
                                <div class="invalid-feedback">Selecione um médico.</div>
                            </div>

                            <div class="mb-3">
                                <label for="data_consulta" class="form-label">Data da Consulta</label>
                                <input type="date" class="form-control" id="data_consulta" name="data_consulta">
                            </div>

                            <div class="mb-3">
                                <label for="descricao_sistemas" class="form-label">Descrição dos Sistemas</label>
                                <input type="text" class="form-control" id="descricao_sistemas" name="descricao_sistemas" maxlength="255">
                            </div>

                            <div class="mb-3">
                                <label for="descricao_medico" class="form-label">Descrição do Médico</label>
                                <input type="text" class="form-control" id="descricao_medico" name="descricao_medico" maxlength="255">
                            </div>

                            <div class="mb-3">
                                <label for="prescricao" class="form-label">Prescrição</label>
                                <input type="text" class="form-control" id="prescricao" name="prescricao" maxlength="255">
                            </div>

                            <div class="mb-3">
                                <label for="observacao" class="form-label">Observação</label>
                                <input type="text" class="form-control" id="observacao" name="observacao" maxlength="255">
                            </div>

                            <div class="mb-4">
                                <label for="anexo" class="form-label">Anexo (PDF, Imagem, etc)</label>
                                <input type="file" class="form-control" id="anexo" name="anexo[]" multiple>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="submit" class="btn btn-primary me-md-2" id="submitBtn">
                                    <span class="spinner-border spinner-border-sm d-none" id="loadingSpinner" role="status"></span>
                                    Salvar
                                </button>
                                <a href="listar_prontuarios.php" class="btn btn-outline-secondary">Ver Prontuários</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('prontuarioForm');
        const submitBtn = document.getElementById('submitBtn');
        const loadingSpinner = document.getElementById('loadingSpinner');
        const alertContainer = document.getElementById('alertContainer');

        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            const paciente = document.getElementById('id_paciente').value;
            const medico = document.getElementById('id_medico').value;

            if (!paciente || !medico) {
                showAlert('Selecione paciente e médico.', 'danger');
                return;
            }

            submitBtn.disabled = true;
            loadingSpinner.classList.remove('d-none');
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Salvando...';

            try {
                const formData = new FormData(form);
                const response = await fetch('salvar_anexo.php', {
                    method: 'POST',
                    body: formData
                });

                if (!response.ok) throw new Error(`HTTP ${response.status}`);

                const contentType = response.headers.get('Content-Type');
                if (!contentType || !contentType.includes('application/json')) {
                    const text = await response.text();
                    console.error('Resposta inesperada:', text);
                    throw new Error('Resposta inválida do servidor.');
                }

                const result = await response.json();
                if (result.success) {
                    showAlert(result.message, 'success');
                    form.reset();
                } else {
                    showAlert(result.message || 'Erro ao salvar prontuário.', 'danger');
                }
            } catch (error) {
                console.error('Erro na requisição:', error);
                showAlert('Erro de conexão ou servidor. ' + error.message, 'danger');
            } finally {
                submitBtn.disabled = false;
                loadingSpinner.classList.add('d-none');
                submitBtn.innerHTML = 'Salvar';
            }
        });

        function showAlert(message, type) {
            alertContainer.innerHTML = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    <i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                </div>
            `;
            alertContainer.scrollIntoView({ behavior: 'smooth' });
        }
    });
    </script>

<?php
if ($_POST) {
    $stmt = $conn->prepare("INSERT INTO prontuario (id_paciente, id_medico, data_consulta, descricao_sistemas, descricao_medico, prescricao, observacao) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "iisssss",
        $_POST['id_paciente'],
        $_POST['id_medico'],
        $_POST['data_consulta'],
        $_POST['descricao_sistemas'],
        $_POST['descricao_medico'],
        $_POST['prescricao'],
        $_POST['observacao']
    );
    $stmt->execute();

    echo json_encode(['success' => true, 'message' => 'Prontuário salvo com sucesso!']);
    exit;
}
?>
