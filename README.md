PHP 8.3 (built-in server, no framework) + predis/predis via Composer, no Dockerfile (Harbour generates it; no PHP extension needed). Store: Redis via `REDIS_URL` (`redis://` or `rediss://:password@host:port`, TLS included).
`GET /healthz` returns `ok`; `GET /smoke` sets a key with a 60 s TTL and reads it back (500 with a message if `REDIS_URL` is unset). The folder keeps its old name (`php-mysql`) because the repo exists.
Listens on `PORT` (default 8080 in the generated image).
