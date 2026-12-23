<?php

declare(strict_types=1);

namespace App\Controllers;

<<<<<<< HEAD
use App\Models\EquipamentosModel;
use App\Models\UsuarioModel;
use Core\Controller;

class HomeController extends Controller {
    public function index(): void {
        $model = new EquipamentosModel();
        $equipamentos = $model->getAllRows();

=======
use App\Models\EquipamentosRepository;
use App\Services\AtivosService;
use Core\Controller;

class HomeController extends Controller
{
    public function index(): void
    {
        $owner = $_SESSION['usuario_perfil'] === 'admin' ? null : (int) $_SESSION['usuario_id'];
        $rows = (new EquipamentosRepository())->select($owner);
        $summary = ['total' => count($rows), 'disponiveis' => 0, 'em_uso' => 0, 'manutencao' => 0];
        foreach ($rows as $row) {
            $key = $row['status'] === 'disponivel' ? 'disponiveis' : $row['status'];
            if (isset($summary[$key])) {
                $summary[$key]++;
            }
        }
        $loans = (new AtivosService())->loans($owner);
        $active = array_filter($loans, static fn (array $p): bool => $p['status'] === 'ativo');
>>>>>>> upstream/main
        $this->view('home', [
            'equipamentosRecentes' => array_slice($rows, 0, 5), 'resumo' => $summary,
            'emprestimosAtivos' => count($active),
            'atrasados' => count(array_filter($active, static fn (array $p): bool => $p['data_devolucao_prevista'] !== null && $p['data_devolucao_prevista'] < date('Y-m-d'))),
        ]);
    }
<<<<<<< HEAD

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
=======
>>>>>>> upstream/main
}
