<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Médico</title>

    <!-- Bootstrap e Ícones -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* Fundo com gradiente suave */
        body {
            background: linear-gradient(to right, #f8f9fa, #e9ecef);
        }
        header {
            background: #0F0F0F;
            color: #FBFBFB;
            padding: 2rem 0;
            text-align: center;
            border-bottom: 4px solid #716969;
        }
        h1 span {
            color: #ffc107;
        }
        .card:hover {
            transform: scale(1.03);
            transition: 0.3s ease-in-out;
        }
        footer {
            background: #0F0F0F;
            color: #FBFBFB;
            text-align: center;
            padding: 1rem;
            margin-top: 3rem;
        }
    </style>
</head>
<body>

    <!-- MENU -->
    <header>
        <?php include('includes/menu.php'); ?>
        <div class="container">
            <h1 class="fw-bold">Bem-vindo ao <span>Sistema Médico</span></h1>
            <p class="lead">Gerencie pacientes, médicos e prontuários de forma simples e eficiente.</p>
        </div>
    </header>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="container my-5">
        <div class="row g-4">
            <!-- Card Pacientes -->
            <div class="col-md-4">
                <div class="card shadow text-center">
                    <div class="card-body">
                        <i class="bi bi-people-fill display-4 text-primary"></i>
                        <h5 class="card-title mt-3">Pacientes</h5>
                        <p class="card-text">Visualize, edite e cadastre novos pacientes no sistema.</p>
                        <a href="listar_pacientes.php" class="btn btn-primary">Gerenciar</a>
                    </div>
                </div>
            </div>

            <!-- Card Médicos -->
            <div class="col-md-4">
                <div class="card shadow text-center">
                    <div class="card-body">
                        <i class="bi bi-person-badge-fill display-4 text-success"></i>
                        <h5 class="card-title mt-3">Médicos</h5>
                        <p class="card-text">Gerencie os profissionais de saúde cadastrados.</p>
                        <a href="listar_medicos.php" class="btn btn-success">Gerenciar</a>
                    </div>
                </div>
            </div>

            <!-- Card Prontuários -->
            <div class="col-md-4">
                <div class="card shadow text-center">
                    <div class="card-body">
                        <i class="bi bi-file-earmark-medical-fill display-4 text-warning"></i>
                        <h5 class="card-title mt-3">Prontuários</h5>
                        <p class="card-text">Acesse os registros médicos e adicione novas consultas.</p>
                        <a href="listar_prontuarios.php" class="btn btn-warning text-dark">Gerenciar</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- RODAPÉ -->
    <footer>
        <p>© <?= date("Y") ?> Sistema Médico — Desenvolvido de forma inteligente</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
