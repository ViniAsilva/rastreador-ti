<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\UsuarioModel;
use Core\Controller;

class LoginController extends Controller {
    public function index(): void {
        $this->viewAuth('login');
    }

    public function autenticar() {
        $usuario = $_POST['nome'] ?? "";
        $senha = $_POST['senha'] ?? "";
        $usuarioModel = new UsuarioModel();
        $usuarioEncontrado = $usuarioModel->autenticar($usuario, $senha);

        if ($usuarioEncontrado) {
            header('Location: /rastreador-ti/public/home');
            exit();
        }

        $this->viewAuth('login', [
            'erro' => 'Usuário ou senha inválido.'
        ]);
    }

    public function logout(): void {
        session_start();

        // limpa usuário da sessão
        unset($_SESSION['usuario']);

        // opcional: limpa tudo
        session_destroy();

        // volta pro login
        header('Location: ?rota=login');
        exit;
    }

    public function cadastro(): void {
        require __DIR__ . '/../Views/login_cadastro.php';
    }

    public function cadastrar(): void {
        $nome = $_POST['nome'] ?? '';
        $email = $_POST['email'] ?? '';
        $senha = $_POST['senha'] ?? '';
        $perfil = $_POST['perfil'] ?? 'user';


        if (!$nome || !$email || !$senha) {
            header('Location: ?rota=login/cadastro');
            exit;
        }

        $model = new UsuarioModel();
        $model->create($nome, $email, $senha, $perfil);

        header('Location: ?rota=login');
        exit;
    }
}
