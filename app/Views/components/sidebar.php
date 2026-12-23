<?php

<<<<<<< HEAD
=======
use Core\Csrf;

>>>>>>> upstream/main
/** @var string $basePath */
$usuario = $_SESSION['usuario'] ?? null;
$url = static fn(string $route): string => htmlspecialchars($basePath . '/' . $route);
$isAdmin = ($_SESSION['usuario_perfil'] ?? '') === 'admin';
$csrfToken = Csrf::token();
?>
<nav class="sidebar d-flex flex-column align-items-center py-4 bg-primary text-dark">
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
        <?php if ($isAdmin): ?>
        <li class="nav-item">
            <a class="nav-link text-white fs-4 rounded" href="<?= $url('home/manutencoes') ?>">
                <i class="bi bi-tools"></i> Manutenções
            </a>
        </li>
<<<<<<< HEAD
        <?php if (($usuario['perfil'] ?? '') === 'admin'): ?>
=======
        <li class="nav-item"><a class="nav-link text-white fs-4 rounded" href="<?= $url('home/categorias') ?>"><i class="bi bi-tags"></i> Categorias</a></li>
        <li class="nav-item"><a class="nav-link text-white fs-4 rounded" href="<?= $url('home/relatorios') ?>"><i class="bi bi-file-earmark-text"></i> Relatórios</a></li>
>>>>>>> upstream/main
            <li class="nav-item">
                <a class="nav-link text-white fs-4 rounded" href="<?= $url('home/usuarios') ?>">
                    <i class="bi bi-people"></i> Usuários
                </a>
            </li>
        <?php endif; ?>
<<<<<<< HEAD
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
=======
        <li class="nav-item"><a class="nav-link text-white fs-4 rounded" href="<?= $url('home/conta') ?>"><i class="bi bi-person-lock"></i> Minha conta</a></li>
    </ul>

    <div class="mt-auto text-center px-3">
        <p class="text-white mb-2"><?= htmlspecialchars((string) ($_SESSION['usuario_nome'] ?? '')) ?></p>
        <form action="<?= $url('logout') ?>" method="post">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
            <button class="btn btn-outline-light" type="submit">
                <i class="bi bi-box-arrow-right"></i> Sair
            </button>
        </form>
    </div>
</nav>
>>>>>>> upstream/main
