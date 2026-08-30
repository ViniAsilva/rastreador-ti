<?php

namespace App\Controllers;

use App\Models\UsuarioRepository;

class UsuarioController {
    private UsuarioRepository $repository;

    public function __construct() {
        $this->repository = new UsuarioRepository();
    }

    public function perfil(): void {
        $usuarioSessao = $_SESSION['usuario'] ?? null;

        if (!$usuarioSessao) {
            header('Location: ?rota=login');
            exit;
        }

        $usuario = $this->repository->findById($usuarioSessao['id']);

        $this->view('perfil', [
            'usuario' => $usuario
        ]);
    }

    public function editar(): void {
        $usuarioSessao = $_SESSION['usuario'] ?? null;

        if (!$usuarioSessao) {
            header('Location: ?rota=login');
            exit;
        }

        $usuario = $this->repository->findById($usuarioSessao['id']);

        $this->view('perfil_editar', [
            'usuario' => $usuario
        ]);
    }

    public function atualizar(): void {
        $usuarioSessao = $_SESSION['usuario'];

        $nome = $_POST['nome'] ?? '';
        $senha = $_POST['senha'] ?? '';

        if (!$nome) {
            header('Location: ?rota=home/perfil/editar');
            exit;
        }

        $this->repository->updateName($usuarioSessao['id'], $nome);

        if (!empty($senha)) {
            $this->repository->updatePassword($usuarioSessao['id'], $senha);
        }

        $_SESSION['usuario']['nome'] = $nome;
        $_SESSION['flash'] = 'Dados atualizados com sucesso.';

        header('Location: ?rota=home/perfil&resultado=atualizado');
        exit;
    }

    private function view(string $view, array $data = []): void {
        extract($data);
        require __DIR__ . '/../Views/layouts/main.php';
    }

    public function excluirProprio(): void {
        $usuarioSessao = $_SESSION['usuario'] ?? null;

        if (!$usuarioSessao) {
            header('Location: ?rota=login');
            exit;
        }

        $this->repository->delete($usuarioSessao['id']);

        unset($_SESSION['usuario']);
        session_destroy();

        header('Location: ?rota=login');
        exit;
    }
}
