<?php
require_once __DIR__ . '/../config/database.php';
try {
    (new Database())->getConnection();
    echo "DB OK";
} catch (Throwable $e) {
    http_response_code(500);
    echo "DB ERROR: " . $e->getMessage();
}
