<?php

/** @var string $basePath */
$usuario = $_SESSION['usuario'] ?? null;
$url = static fn(string $route): string => htmlspecialchars($basePath . '/' . $route);
?>
<nav class="d-flex flex-column align-items-center py-4 bg-primary text-dark" style="width: 300px; min-height: 100vh;">
    <h4 class="text-white fs-2">Rastreador TI</h4>
    <hr>

    <ul class="nav flex-column gap-3">
        <li class="nav-item">
            <a class="nav-link text-white fs-4 rounded" href="<?= $url('home') ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white fs-4 rounded" href="<?= $url('home/equipamentos') ?>">
                <i class="bi bi-pc-display"></i> Equipamentos
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white fs-4 rounded" href="<?= $url('home/emprestimos') ?>">
                <i class="bi bi-arrow-left-right"></i> Empréstimos
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white fs-4 rounded" href="<?= $url('home/manutencoes') ?>">
                <i class="bi bi-tools"></i> Manutenções
            </a>
        </li>
        <?php if (($usuario['perfil'] ?? '') === 'admin'): ?>
            <li class="nav-item">
                <a class="nav-link text-white fs-4 rounded" href="<?= $url('home/usuarios') ?>">
                    <i class="bi bi-people"></i> Usuários
                </a>
            </li>
        <?php endif; ?>
    </ul>
    <div class="px-2 mt-auto w-75">

        <?php if ($usuario): ?>
            <div class="dropdown w-100">

                <button class="btn btn-light w-100 dropdown-toggle"
                        data-bs-toggle="dropdown">

                    <i class="bi bi-person-circle"></i>
                    <?= htmlspecialchars($usuario['nome']) ?>

                </button>

                <ul class="dropdown-menu w-100">
                    <li>
                        <a class="dropdown-item" href="<?= $url('home/perfil') ?>">
                            Meu Perfil
                        </a>
                    </li>

                    <li><hr class="dropdown-divider"></li>

                    <li>
                        <a class="dropdown-item text-danger" href="<?= $url('logout') ?>">
                            Sair
                        </a>
                    </li>
                </ul>

            </div>
        <?php endif; ?>

    </div>

</nav>