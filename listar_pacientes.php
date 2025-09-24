<?php include('includes/menu.php'); ?>
<?php include('conexao.php'); ?>

<?php
$res = $conn->query("SELECT * FROM paciente");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Pacientes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h4 mb-0" style="color: white;"><i class="bi bi-people me-2 text-success"></i>Lista de Pacientes</h2>
        <a href="cadastrar_paciente.php" class="btn btn-success">
            <i class="bi bi-plus-circle me-1"></i> Novo Paciente
        </a>
    </div>

    <?php if ($res->num_rows > 0): ?>
        <div class="table-responsive shadow-sm rounded">
            <table class="table table-hover align-middle">
                <thead class="table-success">
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>CPF</th>
                        <th>Nome da Mãe</th>
                        <th>Data de Nascimento</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $res->fetch_assoc()): ?>
                        <tr>
                            <td><span class="badge bg-secondary"><?= $row['id_paciente'] ?></span></td>
                            <td><?= htmlspecialchars($row['nome_paciente']) ?></td>
                            <td><?= htmlspecialchars($row['cpf_paciente']) ?></td>
                            <td>
                                <?= $row['nome_mae'] ? htmlspecialchars($row['nome_mae']) : "<span class='text-muted'>Não informada</span>" ?>
                            </td>
                            <td>
                                <?= $row['data_nascimento'] ? date('d/m/Y', strtotime($row['data_nascimento'])) : "<span class='text-muted'>-</span>" ?>
                            </td>
                            <td class="text-center">
                                <a href="editar_paciente.php?id=<?= $row['id_paciente'] ?>" class="btn btn-sm btn-outline-warning me-1">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="excluir_paciente.php?id=<?= $row['id_paciente'] ?>" 
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Tem certeza que deseja excluir este paciente?');">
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
            <i class="bi bi-exclamation-circle me-1"></i> Nenhum paciente cadastrado.
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>
