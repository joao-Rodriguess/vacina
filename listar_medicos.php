<?php include('includes/menu.php'); ?>
<?php include('conexao.php'); ?>

<?php
$res = $conn->query("SELECT * FROM medico");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Médicos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h4 mb-0" style="color: white;"><i class="bi bi-people-fill me-2 text-primary"></i>Lista de Médicos</h2>
        <a href="cadastrar_medico.php" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Novo Médico
        </a>
    </div>

    <?php if ($res->num_rows > 0): ?>
        <div class="table-responsive shadow-sm rounded">
            <table class="table table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>Especialidade</th>
                        <th>CRM</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $res->fetch_assoc()): ?>
                        <tr>
                            <td><span class="badge bg-secondary"><?= $row['id_medico'] ?></span></td>
                            <td><?= htmlspecialchars($row['nome_medico']) ?></td>
                            <td>
                                <?php if ($row['especialidade']): ?>
                                    <span class="badge bg-info text-dark"><?= htmlspecialchars($row['especialidade']) ?></span>
                                <?php else: ?>
                                    <span class="text-muted">Não informada</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['CRM']) ?></td>
                            <td class="text-center">
                                <a href="editar_medico.php?id=<?= $row['id_medico'] ?>" class="btn btn-sm btn-outline-warning me-1">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="excluir_medico.php?id=<?= $row['id_medico'] ?>" 
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Tem certeza que deseja excluir este médico?');">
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
            <i class="bi bi-exclamation-circle me-1"></i> Nenhum médico cadastrado.
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>
