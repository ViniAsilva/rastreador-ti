<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow-lg border-0 rounded-4">

                <!-- HEADER -->
                <div class="card-header bg-primary text-white text-center py-4 rounded-top-4">
                    <i class="bi bi-person-circle fs-1"></i>
                    <h4 class="mt-2 mb-0">Meu Perfil</h4>
                </div>

                <!-- BODY -->
                <div class="card-body p-4">

                    <?php if (!empty($_SESSION['flash'])): ?>
                        <div class="alert alert-success">
                            <?= $_SESSION['flash'] ?>
                        </div>
                        <?php unset($_SESSION['flash']); ?>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label text-muted">ID</label>
                        <div class="form-control bg-light">
                            <?= htmlspecialchars($usuario['id']) ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted">Nome</label>
                        <div class="form-control bg-light">
                            <?= htmlspecialchars($usuario['nome']) ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted">Perfil</label>
                        <div class="form-control bg-light">
                            <?= htmlspecialchars($usuario['perfil']) ?>
                        </div>
                    </div>

                </div>

                <div class="card-footer bg-white d-flex justify-content-between">

                    <a href="?rota=home/perfil/editar"
                        class="btn btn-outline-primary">
                        <i class="bi bi-pencil"></i> Editar
                    </a>

                    <form method="POST"
                        action="?rota=home/perfil/excluir"
                        onsubmit="return confirm('Tem certeza que deseja excluir sua conta?')">

                        <button type="submit" class="btn btn-outline-danger">
                            <i class="bi bi-trash"></i> Excluir
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>