<?php

declare(strict_types=1);

namespace Models;

use Config\Database;
use PDO;

class Article
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Conta o total de artigos cadastrados.
     */
    public function countAll(): int
    {
        try {
            return (int) $this->db->query('SELECT COUNT(*) FROM articles')->fetchColumn();
        } catch (\PDOException $e) {
            return 0;
        }
    }

    /**
     * Busca todos os artigos.
     */
    public function getAll(): array
    {
        try {
            $stmt = $this->db->query(
                'SELECT a.*, u.name as author_name
                 FROM articles a
                 LEFT JOIN users u ON a.author_id = u.id
                 ORDER BY a.created_at DESC'
            );
            return $stmt ? $stmt->fetchAll() : [];
        } catch (\PDOException $e) {
            error_log('Models\\Article::getAll erro: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Busca artigos publicados (para o Frontend).
     */
    public function getPublished(int $limit = 10): array
    {
        try {
            $stmt = $this->db->prepare(
                'SELECT a.*, u.name as author_name
                 FROM articles a
                 LEFT JOIN users u ON a.author_id = u.id
                 WHERE a.is_published = 1
                 ORDER BY a.created_at DESC
                 LIMIT :limit'
            );
            $stmt->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (\PDOException $e) {
            error_log('Models\\Article::getPublished erro: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Busca um artigo pelo ID.
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM articles WHERE id = :id LIMIT 1');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Busca um artigo pelo Slug (para o Frontend).
     */
    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*, u.name as author_name
             FROM articles a
             LEFT JOIN users u ON a.author_id = u.id
             WHERE a.slug = :slug AND a.is_published = 1
             LIMIT 1'
        );
        $stmt->bindValue(':slug', $slug, PDO::PARAM_STR);
        $stmt->execute();

        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Cria um novo artigo.
     */
    public function create(array $data): int
    {
        $slug = $data['slug'] ?? $this->generateSlug((string) $data['title']);

        $stmt = $this->db->prepare(
            'INSERT INTO articles (title, slug, content, featured_image, is_published, author_id)
             VALUES (:title, :slug, :content, :featured_image, :is_published, :author_id)'
        );

        $stmt->execute([
            ':title' => $data['title'],
            ':slug' => $slug,
            ':content' => $data['content'],
            ':featured_image' => $data['featured_image'] ?? null,
            ':is_published' => (int) ($data['is_published'] ?? 0),
            ':author_id' => (int) $data['author_id'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Atualiza um artigo existente.
     */
    public function update(int $id, array $data): bool
    {
        $query = 'UPDATE articles SET title = :title, slug = :slug, content = :content, is_published = :is_published';
        $params = [
            ':id' => $id,
            ':title' => $data['title'],
            ':slug' => $data['slug'] ?? $this->generateSlug((string) $data['title']),
            ':content' => $data['content'],
            ':is_published' => (int) ($data['is_published'] ?? 0),
        ];

        if (isset($data['featured_image'])) {
            $query .= ', featured_image = :featured_image';
            $params[':featured_image'] = $data['featured_image'];
        }

        $query .= ' WHERE id = :id';

        $stmt = $this->db->prepare($query);
        return $stmt->execute($params);
    }

    /**
     * Exclui um artigo.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM articles WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Gera um slug amigável para URL baseado no título com fallback seguro caso iconv falhe.
     */
    public function generateSlug(string $string): string
    {
        $slug = (string) preg_replace('~[^\pL\d]+~u', '-', $string);
        if (function_exists('iconv')) {
            $transliterated = @iconv('utf-8', 'us-ascii//TRANSLIT//IGNORE', $slug);
            if ($transliterated !== false) {
                $slug = $transliterated;
            }
        }
        $slug = (string) preg_replace('~[^-\w]+~', '', $slug);
        $slug = trim($slug, '-');
        $slug = (string) preg_replace('~-+~', '-', $slug);
        $slug = strtolower($slug);

        if ($slug === '') {
            $slug = 'artigo';
        }

        return $slug . '-' . substr(bin2hex(random_bytes(3)), 0, 4);
    }
}
