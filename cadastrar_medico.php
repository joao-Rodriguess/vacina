<?php include('includes/menu.php'); ?>
<?php include('conexao.php'); ?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Médico</title>
    <!-- Bootstrap 5 CSS via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Ícones do Bootstrap (opcional) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h2 class="h4 mb-0"><i class="bi bi-person-plus me-2"></i>Cadastro de Médico</h2>
                    </div>
                    <div class="card-body p-4">
                        <!-- Alerta de Sucesso/Erro (inicialmente oculto) -->
                        <div id="alertContainer"></div>

                        <form id="medicoForm">
                            <div class="mb-3">
                                <label for="nome_medico" class="form-label">Nome Completo <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nome_medico" name="nome_medico" required 
                                       placeholder="Digite o nome completo do médico" maxlength="100">
                                <div class="invalid-feedback">Nome é obrigatório.</div>
                            </div>

                            <div class="mb-3">
                                <label for="especialidade" class="form-label">Especialidade</label>
                                <input type="text" class="form-control" id="especialidade" name="especialidade" 
                                       placeholder="Ex: Cardiologia, Pediatria" maxlength="50">
                            </div>

                            <div class="mb-4">
                                <label for="CRM" class="form-label">CRM <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="CRM" name="CRM" required 
                                       placeholder="Ex: 12345-SP" pattern="[0-9]{1,7}-[A-Z]{2}" 
                                       title="Formato: NNNNNNN-UF (ex: 12345-SP)">
                                <div class="form-text">Formato: Número seguido de -UF (ex: 12345-SP)</div>
                                <div class="invalid-feedback">CRM inválido. Use o formato correto.</div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="submit" class="btn btn-primary me-md-2" id="submitBtn">
                                    <span class="spinner-border spinner-border-sm d-none" id="loadingSpinner" role="status"></span>
                                    Cadastrar
                                </button>
                                <button type="button" class="btn btn-outline-secondary" onclick="window.location.href='listar_medicos.php'">Ver Médicos Cadastrados</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- JavaScript Personalizado -->
   <script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('medicoForm');
    const submitBtn = document.getElementById('submitBtn');
    const loadingSpinner = document.getElementById('loadingSpinner');
    const alertContainer = document.getElementById('alertContainer');
    const crmInput = document.getElementById('CRM');

    // Máscara para CRM (simplificada)
    crmInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, ''); // Só números
        value = value.slice(0, 7); // Máx 7 dígitos
        let uf = e.target.value.split('-')[1] || '';
        if (uf.length > 2) uf = uf.slice(0, 2).toUpperCase();
        e.target.value = value + (uf ? '-' + uf : '');
    });

    // Validação e submit
    form.addEventListener('submit', async function(e) {
        e.preventDefault();

        // Validação frontend
        const nome = document.getElementById('nome_medico').value.trim();
        const crm = document.getElementById('CRM').value.trim();
        if (!nome || !crm) {
            showAlert('Preencha todos os campos obrigatórios.', 'danger');
            return;
        }
        if (!/^[0-9]{1,7}-[A-Z]{2}$/.test(crm)) {
            showAlert('Formato de CRM inválido. Use: NNNNNNN-UF (ex: 12345-SP)', 'danger');
            return;
        }

        // Loading
        submitBtn.disabled = true;
        loadingSpinner.classList.remove('d-none');
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Cadastrando...';

        try {
            const formData = new FormData(form);
            console.log('Enviando dados:', Object.fromEntries(formData)); // Debug: veja no console

            const response = await fetch('cadastrar_medico.php', { // Verifique se o caminho está correto!
                method: 'POST',
                body: formData
            });

            console.log('Status da resposta:', response.status, response.statusText); // Debug
            console.log('Headers:', response.headers.get('Content-Type')); // Deve ser application/json

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }

            // Verifica se é JSON antes de parsear
            const contentType = response.headers.get('Content-Type');
            if (!contentType || !contentType.includes('application/json')) {
                const text = await response.text();
                console.error('Resposta não é JSON:', text.substring(0, 200)); // Debug: mostra o início da resposta
                throw new Error('Resposta inválida do servidor (não é JSON). Verifique o console.');
            }

            const result = await response.json();
            console.log('JSON recebido:', result); // Debug

            if (result.success) {
                showAlert(result.message, 'success');
                form.reset();
            } else {
                showAlert(result.message || 'Erro desconhecido.', 'danger');
            }
        } catch (error) {
            console.error('Erro completo na requisição:', error);
            showAlert('Erro de conexão ou servidor. ' + error.message, 'danger');
        } finally {
            // Reset botão
            submitBtn.disabled = false;
            loadingSpinner.classList.add('d-none');
            submitBtn.innerHTML = 'Cadastrar';
        }
    });

    // Função de alerta (melhorada)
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
    $stmt = $conn->prepare("INSERT INTO medico (nome_medico, especialidade, CRM) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $_POST['nome_medico'], $_POST['especialidade'], $_POST['CRM']);
    $stmt->execute();

    echo "<p>Médico cadastrado com sucesso!</p>";
}
?>



</body>
</html>