<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\UsuarioModel;
use Core\Controller;
use Core\Csrf;

<<<<<<< HEAD
class LoginController extends Controller {
    public function index(): void {
        $this->viewAuth('login');
    }

    public function autenticar() {
        $usuario = $_POST['nome'] ?? "";
        $senha = $_POST['senha'] ?? "";
        $usuarioModel = new UsuarioModel();
        $usuarioEncontrado = $usuarioModel->autenticar($usuario, $senha);
=======
class LoginController extends Controller
{
    public function index(): void
    {
        if (isset($_SESSION['usuario_id'])) {
            $this->redirect('home');
        }

        $this->viewAuth('login');
    }

    public function autenticar(): void
    {
        Csrf::validar();
>>>>>>> upstream/main

        $email = trim((string) ($_POST['email'] ?? ''));
        $senha = (string) ($_POST['senha'] ?? '');
        $usuario = (new UsuarioModel())->autenticar($email, $senha);

        if ($usuario !== null) {
            session_regenerate_id(true);
            $_SESSION['usuario_id'] = (int) $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_perfil'] = $usuario['perfil'];
            $_SESSION['senha_versao'] = hash('sha256', $usuario['senha_hash']);
            unset($_SESSION['csrf_token']);
            $this->redirect('home');
        }

        $this->viewAuth('login', [
            'erro' => 'E-mail ou senha inválidos.',
            'email' => $email,
        ]);
    }

<<<<<<< HEAD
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
=======
    public function logout(): void
    {
        Csrf::validar();

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }

        session_destroy();
        $this->redirect('login');
>>>>>>> upstream/main
    }
}
