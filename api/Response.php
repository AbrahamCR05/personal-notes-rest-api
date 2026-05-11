<?php
// api/Response.php
class Response {
    public static function json(mixed $data, int $status = 200): void {
        http_response_code($status);
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

    public static function success(mixed $data, int $status = 200, string $message = 'OK'): void {
        self::json(['status' => 'success', 'message' => $message, 'data' => $data], $status);
    }

    public static function error(int $status, string $message): void {
        self::json(['status' => 'error', 'message' => $message], $status);
    }

    public static function notFound(string $message = 'Resource not found.'): void {
        self::error(404, $message);
    }

    public static function methodNotAllowed(): void {
        self::error(405, 'Method not allowed.');
    }
}
