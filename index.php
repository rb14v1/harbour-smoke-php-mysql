<?php
require __DIR__ . "/vendor/autoload.php";

$path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);

function out(int $status, $body, string $type = "application/json"): void {
    http_response_code($status);
    header("Content-Type: $type");
    echo is_string($body) ? $body : json_encode($body);
}

if ($path === "/healthz") {
    out(200, "ok", "text/plain");
} elseif ($path === "/smoke") {
    $url = getenv("REDIS_URL");
    if (!$url) {
        out(500, ["ok" => false, "error" => "REDIS_URL is not set"]);
        return;
    }
    try {
        // redis:// or rediss:// (TLS) with password; Predis parses the URL
        $redis = new Predis\Client($url, ["parameters" => ["timeout" => 5, "read_write_timeout" => 5]]);
        $key = "smoke:" . bin2hex(random_bytes(8));
        $redis->set($key, "smoke", "EX", 60);
        out(200, ["ok" => $redis->get($key) === "smoke", "store" => "redis", "key" => $key]);
    } catch (Throwable $e) {
        out(500, ["ok" => false, "error" => $e->getMessage()]);
    }
} else {
    out(404, "not found", "text/plain");
}
