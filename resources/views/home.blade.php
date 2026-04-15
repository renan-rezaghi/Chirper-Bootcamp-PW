<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Sistema 3º DS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fc; }
        .navbar { background-color: #4e73df; }
        .card-menu { transition: 0.3s; border: none; cursor: pointer; }
        .card-menu:hover { transform: translateY(-5px); shadow: 0 1rem 3rem rgba(0,0,0,.175); }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/home"><i class="bi bi-code-slash me-2"></i>SISTEMA DS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="/home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="/perfil">Perfil</a></li>
                    <li class="nav-item"><a class="nav-link" href="/sobre">Sobre</a></li>
                    <li class="nav-item"><a class="nav-link text-warning" href="/">Sair</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row mb-4">
            <div class="col">
                <h1 class="fw-bold text-gray-800">Dashboard</h1>
                <p class="text-muted">Bem-vindo ao seu painel de controle administrativo.</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card card-menu shadow-sm p-4 text-center" onclick="location.href='/perfil'">
                    <i class="bi bi-person-circle display-4 text-primary mb-3"></i>
                    <h5>Meu Perfil</h5>
                    <p class="small text-muted">Gerencie suas informações pessoais.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-menu shadow-sm p-4 text-center" onclick="location.href='/sobre'">
                    <i class="bi bi-info-square-fill display-4 text-success mb-3"></i>
                    <h5>Sobre o Projeto</h5>
                    <p class="small text-muted">Detalhes técnicos e equipe.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-menu shadow-sm p-4 text-center" onclick="location.href='/cadastro'">
                    <i class="bi bi-person-plus-fill display-4 text-info mb-3"></i>
                    <h5>Novo Cadastro</h5>
                    <p class="small text-muted">Adicione novos usuários.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>