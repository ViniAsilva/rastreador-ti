<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\EquipamentosModel;
use App\Models\UsuarioModel;
use Core\Controller;

class HomeController extends Controller {
    public function index(): void {
        $model = new EquipamentosModel();
        $equipamentos = $model->getAllRows();

        $this->view('home', [
            'equipamentosRecentes' => array_slice($equipamentos, 0, 5),
            'resumo' => $model->getDashboardSummary(),
        ]);
    }

    public function categorias(): void {
        $this->view('categorias');
    }

    public function emprestimos(): void {
        $this->view('emprestimos');
    }

    public function manutencoes(): void {
        $this->view('manutencoes');
    }

    public function usuarios(): void {
        $this->checkAdmin();

        $model = new UsuarioModel();
        $usuarios = $model->findAll();

        $this->view('usuarios', [
            'usuarios' => $usuarios
        ]);
    }


     public function excluirUsuario(): void
    {
        $this->checkAdmin();

        $id = $_POST['id'] ?? null;

        if (!$id) {
            header('Location: ?rota=home/usuarios');
            exit;
        }

        $model = new UsuarioModel();
        $model->delete((int)$id);

        $_SESSION['flash'] = 'Usuário excluído com sucesso.';

        header('Location: ?rota=home/usuarios');
        exit;
    }

    private function checkAdmin(): void
    {
        $usuario = $_SESSION['usuario'] ?? null;

        if (!$usuario || ($usuario['perfil'] ?? null) !== 'admin') {
            header('Location: ?rota=home');
            exit;
        }
    }
}
