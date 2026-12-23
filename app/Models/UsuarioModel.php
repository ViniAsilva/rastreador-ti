<?php

declare(strict_types=1);

namespace App\Models;

<<<<<<< HEAD
class UsuarioModel {
    public int $id, $ativo;
    public string $nome, $email, $senha, $perfil, $criado_em, $atualizado_em;

    public function autenticar(string $usuario, string $senha): bool {
        $repository = new UsuarioRepository();

        $data = $repository->findByNome($usuario);

        if (!$data) {
            return false;
        }

        if (!password_verify($senha, $data['senha_hash'])) {
            return false;
        }

        $_SESSION['usuario'] = [
            'id' => $data['id'],
            'nome' => $data['nome'],
            'perfil' => $data['perfil']
        ];

        return true;
    }

    public function findById(int $id): array|false {
        $repository = new UsuarioRepository();

        return $repository->findById($id);
    }

    public function findAll(): array {
        $repository = new UsuarioRepository();

        return $repository->findAll();
    }

    public function update(int $id, string $nome): bool {
        $repository = new UsuarioRepository();

        return $repository->updateName($id, $nome);
    }

    public function delete(int $id): bool {
        $repository = new UsuarioRepository();

        return $repository->delete($id);
    }

    public function create(string $nome, string $email, string $senha, string $perfil) {
        $repository = new UsuarioRepository();
        return $repository->create($nome, $email, $senha, $perfil);
=======
class UsuarioModel
{
    /** @return array{id: int, nome: string, email: string, perfil: string}|null */
    public function autenticar(string $email, string $senha): ?array
    {
        return (new UsuarioRepository())->autenticar($email, $senha);
>>>>>>> upstream/main
    }
}
