<?php
require_once __DIR__ . '/../config/db.php';

class Post
{
    public int $id;
    public string $title;
    public string $content;
    public string $created_at;

    public function __construct(
        int $id,
        string $title,
        string $content,
        string $created_at
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->content = $content;
        $this->created_at = $created_at;
    }

    public static function getAll(): array
    {
        $conn = getDbConnection();

        $sql = "
            SELECT id, title, content, created_at
            FROM posts
            ORDER BY created_at DESC
        ";

        $result = $conn->query($sql);
        $posts = [];

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $posts[] = new Post(
                    (int) $row['id'],
                    $row['title'],
                    $row['content'],
                    $row['created_at']
                );
            }
        }

        return $posts;
    }

    public static function search(string $query): array
    {
        $conn = getDbConnection();

        $sql = "
            SELECT id, title, content, created_at
            FROM posts
            WHERE title LIKE ?
               OR content LIKE ?
            ORDER BY created_at DESC
        ";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            die('Помилка підготовки запиту: ' . $conn->error);
        }

        $like = '%' . $query . '%';
        $stmt->bind_param('ss', $like, $like);
        $stmt->execute();

        $result = $stmt->get_result();
        $posts = [];

        while ($row = $result->fetch_assoc()) {
            $posts[] = new Post(
                (int) $row['id'],
                $row['title'],
                $row['content'],
                $row['created_at']
            );
        }

        $stmt->close();
        return $posts;
    }

    public static function create(string $title, string $content): bool
    {
        if (mb_strlen($title) < 2 || mb_strlen($content) < 3) {
            return false;
        }

        $db = getDbConnection();
        $stmt = $db->prepare(
            "INSERT INTO posts (title, content) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $title, $content);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public static function find(int $id): ?Post
    {
        $db = getDbConnection();
        $stmt = $db->prepare(
            "SELECT id, title, content, created_at FROM posts WHERE id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res->fetch_assoc();
        $stmt->close();

        if (!$row) return null;

        return new Post(
            (int)$row['id'],
            $row['title'],
            $row['content'],
            $row['created_at']
        );
    }

    public static function update(int $id, string $title, string $content): bool
    {
        if (mb_strlen($title) < 2 || mb_strlen($content) < 3) {
            return false;
        }

        $db = getDbConnection();
        $stmt = $db->prepare(
            "UPDATE posts SET title = ?, content = ? WHERE id = ?"
        );
        $stmt->bind_param("ssi", $title, $content, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public static function delete(int $id): bool
    {
        $db = getDbConnection();
        $stmt = $db->prepare(
            "DELETE FROM posts WHERE id = ?"
        );
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

}
