<?php
// api/controllers/AuthorController.php
class AuthorController {
    private PDO $db;
    public function __construct() { $this->db = Database::getConnection(); }

    public function index(): void {
        $rows = $this->db->query(
            'SELECT a.*, COUNT(n.id) AS note_count
             FROM authors a
             LEFT JOIN notes n ON n.author_id = a.id
             GROUP BY a.id ORDER BY a.name'
        )->fetchAll();
        Response::success($rows);
    }

    public function show(int $id): void {
        $stmt = $this->db->prepare('SELECT * FROM authors WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $author = $stmt->fetch();
        if (!$author) Response::notFound("Author {$id} not found.");
        Response::success($author);
    }

    public function store(): void {
        $body = json_decode(file_get_contents('php://input'), true) ?? [];
        if (empty($body['name'])) {
            Response::error(422, 'Field "name" is required.');
        }
        $stmt = $this->db->prepare('INSERT INTO authors (name, email) VALUES (:name, :email)');
        $stmt->execute([':name' => trim($body['name']), ':email' => $body['email'] ?? null]);
        $this->show((int)$this->db->lastInsertId());
    }
}
