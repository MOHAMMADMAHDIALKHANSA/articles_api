<?php
class Article
{
    private PDO $conn;
    public ?int $id = null;
    public string $title = "";
    public string $content = "";
    public string $author = "";
    public ?string $created_at = null;
    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }
    public function create(): bool
    {
        $sql = "INSERT INTO articles (title, content, author) VALUES (:title, :content, :author)";
        $stmt = $this->conn->prepare($sql);
        $ok = $stmt->execute([
            ':title'   => $this->title,
            ':content' => $this->content,
            ':author'  => $this->author,
        ]);
        if ($ok) {
            $this->id = (int)$this->conn->lastInsertId();
            $this->created_at = $this->fetchCreatedAt($this->id);
        }
        return $ok;
    }
    public function delete(): bool
    {
        $sql = "DELETE FROM articles WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => (int)$this->id]);
    }
    public function getById(): bool
    {
        $sql = "SELECT id, title, content, author, created_at FROM articles WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => (int)$this->id]);
        $row = $stmt->fetch();
        if (!$row) return false;
        $this->id         = (int)$row['id'];
        $this->title      = $row['title'];
        $this->content    = $row['content'];
        $this->author     = $row['author'];
        $this->created_at = $row['created_at'];
        return true;
    }
    private function fetchCreatedAt(int $id): ?string
    {
        $stmt = $this->conn->prepare("SELECT created_at FROM articles WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $r = $stmt->fetch();
        return $r ? $r['created_at'] : null;
    }
}
