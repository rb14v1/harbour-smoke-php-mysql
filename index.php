<?php
$path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);

function out(int $status, $body, string $type = "application/json"): void {
    http_response_code($status);
    header("Content-Type: $type");
    echo is_string($body) ? $body : json_encode($body);
}

if ($path === "/healthz") {
    out(200, "ok", "text/plain");
} elseif ($path === "/smoke") {
    $host = getenv("DB_HOST");
    $name = getenv("DB_NAME");
    if (!$host || !$name) {
        out(500, ["ok" => false, "error" => "DB_HOST and DB_NAME are not set"]);
        return;
    }
    try {
        $db = new PDO("mysql:host=$host;port=" . (getenv("DB_PORT") ?: "3306") . ";dbname=$name;charset=utf8mb4", getenv("DB_USER") ?: "", getenv("DB_PASSWORD") ?: "", [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 5]);
        $db->exec("CREATE TABLE IF NOT EXISTS smoke_ping (id INT AUTO_INCREMENT PRIMARY KEY, note VARCHAR(100) NOT NULL)");
        $db->prepare("INSERT INTO smoke_ping (note) VALUES (?)")->execute(["smoke"]);
        $id = (int) $db->lastInsertId();
        $stmt = $db->prepare("SELECT note FROM smoke_ping WHERE id = ?");
        $stmt->execute([$id]);
        out(200, ["ok" => $stmt->fetchColumn() === "smoke", "store" => "mysql", "id" => $id]);
    } catch (Throwable $e) {
        out(500, ["ok" => false, "error" => $e->getMessage()]);
    }
} else {
    out(404, "not found", "text/plain");
}
