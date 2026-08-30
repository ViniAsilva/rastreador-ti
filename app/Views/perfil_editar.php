<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow-lg border-0 rounded-4">

                <div class="card-header bg-primary text-white text-center py-4 rounded-top-4">
                    <i class="bi bi-pencil-square fs-1"></i>
                    <h4 class="mt-2 mb-0">Editar Perfil</h4>
                </div>

                <div class="card-body p-4">

                    <form method="POST" action="?rota=home/perfil/atualizar">

                        <div class="mb-3">
                            <label class="form-label">Nome</label>
                            <input type="text"
                                   name="nome"
                                   class="form-control"
                                   value="<?= htmlspecialchars($usuario['nome']) ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nova Senha (opcional)</label>
                            <input type="password"
                                   name="senha"
                                   class="form-control">
                        </div>

                        <div class="d-flex justify-content-between">

                            <a href="?rota=home/perfil"
                               class="btn btn-secondary">
                                Voltar
                            </a>

                            <button class="btn btn-success">
                                Salvar
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>