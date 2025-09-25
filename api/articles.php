<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Article.php';
try {
    $db = (new Database())->getConnection();
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "DB connection failed"]);
    exit;
}
$article = new Article($db);
$method = $_SERVER['REQUEST_METHOD'];
switch ($method) {
    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        if (!empty($data['title']) && !empty($data['content']) && !empty($data['author'])) {
            $article->title   = trim($data['title']);
            $article->content = trim($data['content']);
            $article->author  = trim($data['author']);
            if ($article->create()) {
                http_response_code(201);
                echo json_encode([
                    "status" => "success",
                    "message" => "Article was created successfully.",
                    "data" => [
                        "id" => $article->id,
                        "created_at" => $article->created_at
                    ]
                ]);
            } else {
                http_response_code(503);
                echo json_encode(["status" => "error", "message" => "Unable to create article."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Data is incomplete."]);
        }
        break;
    case 'DELETE':
        $data = json_decode(file_get_contents("php://input"), true);
        if (!empty($data['id'])) {
            $article->id = (int)$data['id'];
            if ($article->delete()) {
                http_response_code(200);
                echo json_encode(["status" => "success", "message" => "Article was deleted successfully."]);
            } else {
                http_response_code(404);
                echo json_encode(["status" => "error", "message" => "Article not found or not deleted."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "ID is missing."]);
        }
        break;
    case 'GET':
        if (isset($_GET['id'])) {
            $article->id = (int)$_GET['id'];
            if ($article->getById()) {
                http_response_code(200);
                echo json_encode([
                    "status" => "success",
                    "data" => [
                        "id" => $article->id,
                        "title" => $article->title,
                        "content" => $article->content,
                        "author" => $article->author,
                        "created_at" => $article->created_at
                    ]
                ]);
            } else {
                http_response_code(404);
                echo json_encode(["status" => "error", "message" => "Article not found."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "ID parameter is required."]);
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(["status" => "error", "message" => "Method not allowed."]);
        break;
}
