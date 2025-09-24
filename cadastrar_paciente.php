<?php include('includes/menu.php'); ?>
<?php include('conexao.php'); ?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Paciente</title>
    <!-- Bootstrap 5 CSS via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Ícones do Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h2 class="h4 mb-0"><i class="bi bi-person-plus me-2"></i>Cadastro de Paciente</h2>
                    </div>
                    <div class="card-body p-4">
                        <!-- Alerta de sucesso/erro -->
                        <div id="alertContainer"></div>

                        <form id="pacienteForm">
                            <div class="mb-3">
                                <label for="nome_paciente" class="form-label">Nome Completo <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nome_paciente" name="nome_paciente" required placeholder="Digite o nome completo do paciente" maxlength="100">
                                <div class="invalid-feedback">Nome é obrigatório.</div>
                            </div>

                            <div class="mb-3">
                                <label for="cpf_paciente" class="form-label">CPF <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="cpf_paciente" name="cpf_paciente" required placeholder="Digite o CPF do paciente" maxlength="14">
                                <div class="invalid-feedback">CPF é obrigatório.</div>
                            </div>

                            <div class="mb-3">
                                <label for="nome_mae" class="form-label">Nome da Mãe</label>
                                <input type="text" class="form-control" id="nome_mae" name="nome_mae" placeholder="Digite o nome da mãe" maxlength="100">
                            </div>

                            <div class="mb-4">
                                <label for="data_nascimento" class="form-label">Data de Nascimento</label>
                                <input type="date" class="form-control" id="data_nascimento" name="data_nascimento">
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="submit" class="btn btn-primary me-md-2" id="submitBtn">
                                    <span class="spinner-border spinner-border-sm d-none" id="loadingSpinner" role="status"></span>
                                    Cadastrar
                                </button>
                                <a href="listar_pacientes.php" class="btn btn-outline-secondary">Ver Pacientes Cadastrados</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('pacienteForm');
        const submitBtn = document.getElementById('submitBtn');
        const loadingSpinner = document.getElementById('loadingSpinner');
        const alertContainer = document.getElementById('alertContainer');

        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            const nome = document.getElementById('nome_paciente').value.trim();
            const cpf = document.getElementById('cpf_paciente').value.trim();

            if (!nome || !cpf) {
                showAlert('Preencha os campos obrigatórios.', 'danger');
                return;
            }

            // Exibe spinner e desabilita botão
            submitBtn.disabled = true;
            loadingSpinner.classList.remove('d-none');
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Cadastrando...';

            try {
                const formData = new FormData(form);
                const response = await fetch('cadastrar_paciente.php', {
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
                    showAlert(result.message || 'Erro ao cadastrar paciente.', 'danger');
                }
            } catch (error) {
                console.error('Erro na requisição:', error);
                showAlert('Erro de conexão ou servidor. ' + error.message, 'danger');
            } finally {
                submitBtn.disabled = false;
                loadingSpinner.classList.add('d-none');
                submitBtn.innerHTML = 'Cadastrar';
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
    $stmt = $conn->prepare("INSERT INTO paciente (nome_paciente, cpf_paciente, nome_mae, data_nascimento) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $_POST['nome_paciente'], $_POST['cpf_paciente'], $_POST['nome_mae'], $_POST['data_nascimento']);
    $stmt->execute();

    echo json_encode(['success' => true, 'message' => 'Paciente cadastrado com sucesso!']);
    exit;
}
?>
</body>
</html>