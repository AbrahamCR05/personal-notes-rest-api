<?php
// api/controllers/ClassificationController.php
class ClassificationController {
    private PDO $db;
    public function __construct() { $this->db = Database::getConnection(); }

    public function index(): void {
        $rows = $this->db->query('SELECT * FROM classifications ORDER BY name')->fetchAll();
        Response::success($rows);
    }
}
