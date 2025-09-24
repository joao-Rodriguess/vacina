<?php include('includes/menu.php'); ?>
<?php include('conexao.php'); ?>

<?php
$res = $conn->query("
    SELECT p.id, pa.nome_paciente, m.nome_medico, p.data_consulta, p.prescricao, p.anexo 
    FROM prontuario p
    JOIN paciente pa ON p.id_paciente = pa.id_paciente
    JOIN medico m ON p.id_medico = m.id_medico
");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Prontuários</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h4 mb-0" style="color: white;"><i class="bi bi-file-earmark-text me-2 text-warning"></i>Lista de Prontuários</h2>
        <a href="cadastrar_prontuario.php" class="btn btn-warning text-dark">
            <i class="bi bi-plus-circle me-1"></i> Novo Prontuário
        </a>
    </div>

    <?php if ($res->num_rows > 0): ?>
        <div class="table-responsive shadow-sm rounded">
            <table class="table table-hover align-middle">
                <thead class="table-warning">
                    <tr>
                        <th>#</th>
                        <th>Paciente</th>
                        <th>Médico</th>
                        <th>Data Consulta</th>
                        <th>Prescrição</th>
                        <th>Anexo</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $res->fetch_assoc()): ?>
                        <tr>
                            <td><span class="badge bg-secondary"><?= $row['id'] ?></span></td>
                            <td><?= htmlspecialchars($row['nome_paciente']) ?></td>
                            <td><?= htmlspecialchars($row['nome_medico']) ?></td>
                            <td>
                                <?= $row['data_consulta'] ? date('d/m/Y', strtotime($row['data_consulta'])) : "<span class='text-muted'>-</span>" ?>
                            </td>
                            <td><?= htmlspecialchars($row['prescricao']) ?: "<span class='text-muted'>Sem prescrição</span>" ?></td>
                            <td>
                                <?php if ($row['anexo']): ?>
                                    <a href="<?= htmlspecialchars($row['anexo']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-paperclip"></i> Ver
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">Nenhum</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="editar_prontuario.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-warning me-1">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="excluir_prontuario.php?id=<?= $row['id'] ?>" 
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Tem certeza que deseja excluir este prontuário?');">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-warning text-center">
            <i class="bi bi-exclamation-triangle me-1"></i> Nenhum prontuário cadastrado.
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>
