<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastro - Rastreador TI</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #0d6efd;
        }

        .login-card {
            max-width: 400px;
            width: 100%;
        }
    </style>
</head>

<body class="d-flex justify-content-center align-items-center vh-100">

    <div class="card login-card shadow-lg border-0">

        <div class="card-body p-4">

            <h3 class="text-center mb-4">
                <i class="bi bi-person-plus"></i>
                Criar Conta
            </h3>

            <form action="?rota=login/cadastrar" method="POST">

                <div class="mb-3">
                    <label>Usuário</label>
                    <input type="text" name="nome" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Perfil</label>
                    <select name="perfil" class="form-control" required>
                        <option value="user">Usuário</option>
                        <option value="admin">Administrador</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Senha</label>
                    <input type="password" name="senha" class="form-control" required>
                </div>

                <button class="btn btn-success w-100">
                    Cadastrar
                </button>

            </form>

            <div class="text-center mt-3">
                <a href="?rota=login">Voltar ao login</a>
            </div>

        </div>

    </div>

</body>

</html>