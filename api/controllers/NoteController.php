<?php
// api/controllers/NoteController.php
class NoteController {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // GET /notes
    public function index(): void {
        $classification = $_GET['classification'] ?? null;
        $author_id      = $_GET['author_id']      ?? null;
        $search         = $_GET['search']          ?? null;

        $sql    = $this->baseQuery();
        $params = [];
        $where  = [];

        if ($classification) {
            $where[]  = 'c.name = :classification';
            $params[':classification'] = $classification;
        }
        if ($author_id) {
            $where[]  = 'n.author_id = :author_id';
            $params[':author_id'] = (int)$author_id;
        }
        if ($search) {
            $where[]  = '(n.title LIKE :search OR n.body LIKE :search)';
            $params[':search'] = '%' . $search . '%';
        }

        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY n.created_at DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $notes = $stmt->fetchAll();

        Response::success($notes, 200, 'Notes retrieved successfully.');
    }

    // GET /notes/{id}
    public function show(int $id): void {
        $stmt = $this->db->prepare($this->baseQuery() . ' WHERE n.id = :id');
        $stmt->execute([':id' => $id]);
        $note = $stmt->fetch();

        if (!$note) {
            Response::notFound("Note with id={$id} not found.");
        }
        Response::success($note);
    }

    // POST /notes
    public function store(): void {
        $data = $this->parseBody();
        $this->validate($data, ['title', 'body', 'author_id', 'classification_id']);

        $stmt = $this->db->prepare(
            'INSERT INTO notes (title, body, author_id, classification_id)
             VALUES (:title, :body, :author_id, :classification_id)'
        );
        $stmt->execute([
            ':title'             => trim($data['title']),
            ':body'              => trim($data['body']),
            ':author_id'         => (int)$data['author_id'],
            ':classification_id' => (int)$data['classification_id'],
        ]);

        $newId = (int)$this->db->lastInsertId();
        $this->show($newId); // Returns the full record
    }

    // PUT /notes/{id}  or  PATCH /notes/{id}
    public function update(?int $id, bool $full = true): void {
        if (!$id) {
            Response::error(400, 'Note ID is required for update.');
        }

        // Verify exists
        $check = $this->db->prepare('SELECT id FROM notes WHERE id = :id');
        $check->execute([':id' => $id]);
        if (!$check->fetch()) {
            Response::notFound("Note with id={$id} not found.");
        }

        $data   = $this->parseBody();
        $fields = [];
        $params = [':id' => $id];

        $allowed = ['title', 'body', 'author_id', 'classification_id'];
        foreach ($allowed as $field) {
            if (array_key_exists($field, $data)) {
                $fields[]         = "{$field} = :{$field}";
                $params[":{$field}"] = in_array($field, ['author_id','classification_id'])
                    ? (int)$data[$field]
                    : trim($data[$field]);
            }
        }

        if (empty($fields)) {
            Response::error(422, 'No updatable fields provided.');
        }

        $sql = 'UPDATE notes SET ' . implode(', ', $fields) . ' WHERE id = :id';
        $this->db->prepare($sql)->execute($params);

        $this->show($id);
    }

    // DELETE /notes/{id}
    public function destroy(?int $id): void {
        if (!$id) {
            Response::error(400, 'Note ID is required.');
        }

        $stmt = $this->db->prepare('DELETE FROM notes WHERE id = :id');
        $stmt->execute([':id' => $id]);

        if ($stmt->rowCount() === 0) {
            Response::notFound("Note with id={$id} not found.");
        }

        Response::success(null, 200, "Note {$id} deleted successfully.");
    }

    // ── Helpers ──────────────────────────────────────────────
    private function baseQuery(): string {
        return <<<SQL
        SELECT
            n.id,
            n.title,
            n.body,
            a.id   AS author_id,
            a.name AS author,
            c.id   AS classification_id,
            c.name AS classification,
            n.created_at,
            n.updated_at
        FROM notes n
        JOIN authors         a ON a.id = n.author_id
        JOIN classifications c ON c.id = n.classification_id
        SQL;
    }

    private function parseBody(): array {
        $body = file_get_contents('php://input');
        if (empty($body)) {
            return $_POST ?: [];
        }
        $data = json_decode($body, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new InvalidArgumentException('Invalid JSON body.');
        }
        return $data ?? [];
    }

    private function validate(array $data, array $required): void {
        $missing = array_filter($required, fn($f) => empty($data[$f]));
        if ($missing) {
            throw new InvalidArgumentException(
                'Missing required fields: ' . implode(', ', $missing)
            );
        }
    }
}
