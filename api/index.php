<?php
// api/index.php  — Single-entry REST router
// ---------------------------------------------------------------
// Routes:
//   GET    /notes                  – list all notes
//   GET    /notes/{id}             – get single note
//   POST   /notes                  – create note
//   PUT    /notes/{id}             – update note (full)
//   PATCH  /notes/{id}             – update note (partial)
//   DELETE /notes/{id}             – delete note
//
//   GET    /classifications         – list classifications
//   GET    /authors                 – list authors
//   POST   /authors                 – create author
// ---------------------------------------------------------------

declare(strict_types=1);

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Response.php';
require_once __DIR__ . '/controllers/NoteController.php';
require_once __DIR__ . '/controllers/ClassificationController.php';
require_once __DIR__ . '/controllers/AuthorController.php';

// CORS headers (allow any origin for API usage)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// ── Parse URI ────────────────────────────────────────────────
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = str_replace('/activity14/api/index.php', '', $uri);
$uri    = rtrim($uri, '/');
$method = $_SERVER['REQUEST_METHOD'];

// Strip optional /api prefix
$uri = preg_replace('#^/api#', '', $uri);

$segments = explode('/', ltrim($uri, '/'));
$resource = $segments[0] ?? '';
$id       = isset($segments[1]) && $segments[1] !== '' ? (int)$segments[1] : null;

// ── Route ────────────────────────────────────────────────────
try {
    switch ($resource) {
        case 'notes':
            $ctrl = new NoteController();
            match($method) {
                'GET'    => $id ? $ctrl->show($id)   : $ctrl->index(),
                'POST'   => $ctrl->store(),
                'PUT'    => $ctrl->update($id, full: true),
                'PATCH'  => $ctrl->update($id, full: false),
                'DELETE' => $ctrl->destroy($id),
                default  => Response::methodNotAllowed(),
            };
            break;

        case 'classifications':
            $ctrl = new ClassificationController();
            match($method) {
                'GET'   => $ctrl->index(),
                default => Response::methodNotAllowed(),
            };
            break;

        case 'authors':
            $ctrl = new AuthorController();
            match($method) {
                'GET'  => $id ? $ctrl->show($id) : $ctrl->index(),
                'POST' => $ctrl->store(),
                default => Response::methodNotAllowed(),
            };
            break;

        default:
            Response::notFound('Endpoint not found.');
    }
} catch (PDOException $e) {
    Response::error(500, 'Database error: ' . $e->getMessage());
} catch (InvalidArgumentException $e) {
    Response::error(422, $e->getMessage());
} catch (Throwable $e) {
    Response::error(500, 'Unexpected error: ' . $e->getMessage());
}
