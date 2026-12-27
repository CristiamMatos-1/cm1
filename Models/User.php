<?php

declare(strict_types=1);

namespace Models;

use Config\Database;
use PDO;

class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function countAll(): int
    {
        try {
            return (int) $this->db->query('SELECT COUNT(*) FROM users')->fetchColumn();
        } catch (\PDOException $e) {
            return 0;
        }
    }

    /**
     * Busca todos os usuários.
     */
    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT id, name, email, created_at FROM users ORDER BY name ASC');
        return $stmt ? $stmt->fetchAll() : [];
    }

    /**
     * Busca um usuário pelo ID.
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, name, email FROM users WHERE id = :id LIMIT 1');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $user = $stmt->fetch();
        return $user ?: null;
    }

    /**
     * Busca um usuário pelo e-mail.
     */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        $user = $stmt->fetch();
        return $user ?: null;
    }

    /**
     * Verifica as credenciais do usuário.
     */
    public function authenticate(string $email, string $password): ?array
    {
        $user = $this->findByEmail($email);

        if ($user && password_verify($password, (string) $user['password'])) {
            unset($user['password']);
            return $user;
        }

        return null;
    }

    /**
     * Cria um novo usuário.
     */
    public function create(array $data): bool
    {
        if ($this->findByEmail((string) $data['email'])) {
            return false;
        }

        $stmt = $this->db->prepare(
            'INSERT INTO users (name, email, password) VALUES (:name, :email, :password)'
        );

        return $stmt->execute([
            ':name' => $data['name'],
            ':email' => $data['email'],
            ':password' => password_hash((string) $data['password'], PASSWORD_DEFAULT),
        ]);
    }

    /**
     * Atualiza os dados de um usuário.
     */
    public function update(int $id, array $data): bool
    {
        if (!empty($data['password'])) {
            $stmt = $this->db->prepare(
                'UPDATE users SET name = :name, email = :email, password = :password WHERE id = :id'
            );
            return $stmt->execute([
                ':id' => $id,
                ':name' => $data['name'],
                ':email' => $data['email'],
                ':password' => password_hash((string) $data['password'], PASSWORD_DEFAULT),
            ]);
        }

        $stmt = $this->db->prepare('UPDATE users SET name = :name, email = :email WHERE id = :id');
        return $stmt->execute([
            ':id' => $id,
            ':name' => $data['name'],
            ':email' => $data['email'],
        ]);
    }

    /**
     * Exclui um usuário (impede exclusão do último usuário do sistema).
     */
    public function delete(int $id): bool
    {
        $count = $this->countAll();
        if ($count <= 1) {
            return false;
        }

        $stmt = $this->db->prepare('DELETE FROM users WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
