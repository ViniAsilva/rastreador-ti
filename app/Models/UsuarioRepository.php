<?php

declare(strict_types=1);

namespace App\Models;

use Config\Database;
use PDO;

class UsuarioRepository
{
    private PDO $connection;

    public function __construct()
    {
        $this->connection = Database::getInstance();
    }

<<<<<<< HEAD
    public function autenticar($usuario, $senha) {
        $sql = "SELECT * FROM usuarios WHERE nome = :usuario";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([
            'usuario' => $usuario
        ]);

        $usuarioEncontrado = $stmt->fetch();


        if ($usuarioEncontrado && password_verify($senha, $usuarioEncontrado['senha_hash'])) {
            $_SESSION['usuario'] = [
                'id' => $usuarioEncontrado['id'],
                'nome' => $usuarioEncontrado['nome'],
                'perfil' => $usuarioEncontrado['perfil']
            ];
            return true;
=======
    /** @return array{id: int, nome: string, email: string, perfil: string}|null */
    public function autenticar(string $email, string $senha): ?array
    {
        $statement = $this->connection->prepare(
            'SELECT id, nome, email, senha_hash, perfil
             FROM usuarios
             WHERE email = :email AND ativo = 1
             LIMIT 1'
        );
        $statement->execute(['email' => $email]);
        $usuario = $statement->fetch();

        if ($usuario === false || !password_verify($senha, $usuario['senha_hash'])) {
            return null;
>>>>>>> upstream/main
        }

        return $usuario;
    }

    public function findActive(int $id): ?array
    {
        $statement = $this->connection->prepare('SELECT id, nome, email, perfil, senha_hash FROM usuarios WHERE id = ? AND ativo = 1');
        $statement->execute([$id]);
        return $statement->fetch() ?: null;
    }

    public function findByNome(string $usuario): array|false {
        $sql = "SELECT * FROM usuarios WHERE nome = :usuario";
        $stmt = $this->connection->prepare($sql);

        $stmt->execute([
            'usuario' => $usuario
        ]);

        return $stmt->fetch();
    }

    public function findById(int $id): array|false {
        $sql = "SELECT id, nome, perfil FROM usuarios WHERE id = :id";
        $stmt = $this->connection->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetch();
    }

    public function updateName(int $id, string $nome): bool {
        $sql = "UPDATE usuarios SET nome = :nome WHERE id = :id";
        $stmt = $this->connection->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'nome' => $nome
        ]);
    }

    public function findAll(): array {
        $sql = "SELECT id, nome, email, perfil, ativo FROM usuarios";
        $stmt = $this->connection->query($sql);

        return $stmt->fetchAll();
    }

    public function delete(int $id): bool {
        $sql = "DELETE FROM usuarios WHERE id = :id";
        $stmt = $this->connection->prepare($sql);

        return $stmt->execute([
            'id' => $id
        ]);
    }

    public function updatePassword(int $id, string $senha): bool {
        $sql = "UPDATE usuarios SET senha_hash = :senha WHERE id = :id";
        $stmt = $this->connection->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'senha' => password_hash($senha, PASSWORD_DEFAULT)
        ]);
    }

    public function create(string $nome, string $email, string $senha, string $perfil): bool {
        $sql = "INSERT INTO usuarios (nome, email, senha_hash, perfil, ativo)
            VALUES (:nome, :email, :senha, :perfil, 1)";

        $stmt = $this->connection->prepare($sql);

        return $stmt->execute([
            'nome' => $nome,
            'email' => $email,
            'senha' => password_hash($senha, PASSWORD_DEFAULT),
            'perfil' => $perfil
        ]);
    }
}
