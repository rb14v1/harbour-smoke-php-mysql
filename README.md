PHP 8.3 (built-in server, no framework) + PDO MySQL, own multi-stage Dockerfile (non-root uid 10001). Store: MySQL via `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASSWORD` (optional `DB_PORT`, default 3306); DEPLOY has no MySQL binding, so these must be declared by hand.
`GET /healthz` returns `ok`; `GET /smoke` creates `smoke_ping` if needed, inserts a row and reads it back (500 if `DB_HOST`/`DB_NAME` are unset).
Listens on `PORT` (default 8080 in the image).
