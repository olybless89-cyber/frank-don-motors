<?php
declare(strict_types=1);

function db(): PDO {
    static $pdo;
    if ($pdo) return $pdo;
    $url = getenv('DATABASE_URL') ?: '';
    $opts = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC];
    if ($url && preg_match('#^postgres(ql)?://#', $url)) {
        $u = parse_url($url);
        $dsn = sprintf('pgsql:host=%s;port=%d;dbname=%s', $u['host'], $u['port'] ?? 5432, ltrim($u['path'], '/'));
        parse_str($u['query'] ?? '', $q);
        $dsn .= ';sslmode=' . ($q['sslmode'] ?? (in_array($u['host'], ['localhost', '127.0.0.1'], true) ? 'disable' : 'require'));
        // Neon/pgbouncer pooling: avoid named server-side prepared statements.
        $opts[PDO::PGSQL_ATTR_DISABLE_PREPARES] = true;
        $pdo = new PDO($dsn, urldecode($u['user'] ?? ''), urldecode($u['pass'] ?? ''), $opts);
    } elseif ($url && preg_match('#^mysql://#', $url)) {
        $u = parse_url($url);
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $u['host'] ?? 'localhost', $u['port'] ?? 3306, ltrim($u['path'] ?? '', '/'));
        $pdo = new PDO($dsn, urldecode($u['user'] ?? ''), urldecode($u['pass'] ?? ''), $opts);
        // ANSI_QUOTES lets the same "quoted" identifiers work on MySQL, Postgres and SQLite.
        $pdo->exec("SET SESSION sql_mode = 'ANSI_QUOTES,PIPES_AS_CONCAT,NO_ENGINE_SUBSTITUTION', time_zone = '+01:00'");
    } else {
        $dir = getenv('DATA_DIR') ?: ROOT . '/data';
        if (!is_dir($dir)) mkdir($dir, 0775, true);
        $pdo = new PDO('sqlite:' . $dir . '/fdglm.sqlite', null, null, $opts);
        $pdo->exec('PRAGMA journal_mode=WAL; PRAGMA foreign_keys=ON;');
    }
    migrate($pdo);
    return $pdo;
}
function is_pg(): bool { return db()->getAttribute(PDO::ATTR_DRIVER_NAME) === 'pgsql'; }

function db_all(string $sql, array $p = []): array { $s = db()->prepare($sql); $s->execute(array_values($p)); return $s->fetchAll(); }
function db_one(string $sql, array $p = []): ?array { $s = db()->prepare($sql); $s->execute(array_values($p)); return $s->fetch() ?: null; }
function db_val(string $sql, array $p = []) { $s = db()->prepare($sql); $s->execute(array_values($p)); return $s->fetchColumn(); }
function db_exec(string $sql, array $p = []): int { $s = db()->prepare($sql); $s->execute(array_values($p)); return $s->rowCount(); }
function db_insert(string $table, array $data): int {
    $cols = implode(',', array_map(fn($k) => '"' . $k . '"', array_keys($data)));
    $qs = implode(',', array_fill(0, count($data), '?'));
    $sql = "INSERT INTO $table ($cols) VALUES ($qs)";
    $pdo = db();
    if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'pgsql') {
        $s = $pdo->prepare($sql . ' RETURNING id'); $s->execute(array_values($data)); return (int)$s->fetchColumn();
    }
    $s = $pdo->prepare($sql); $s->execute(array_values($data)); return (int)$pdo->lastInsertId();
}
function db_update(string $table, array $data, int $id): void {
    $set = implode(',', array_map(fn($k) => "\"$k\" = ?", array_keys($data)));
    db_exec("UPDATE $table SET $set WHERE id = ?", [...array_values($data), $id]);
}

function media_store(string $mime, string $bin): int {
    $pdo = db();
    $s = $pdo->prepare(is_pg() ? 'INSERT INTO media (mime, data) VALUES (?, ?) RETURNING id' : 'INSERT INTO media (mime, data) VALUES (?, ?)');
    $s->bindValue(1, $mime);
    $s->bindValue(2, $bin, PDO::PARAM_LOB);
    $s->execute();
    return is_pg() ? (int)$s->fetchColumn() : (int)$pdo->lastInsertId();
}
function media_get(int $id): ?array {
    $r = db_one('SELECT mime, data FROM media WHERE id = ?', [$id]);
    if ($r && is_resource($r['data'])) $r['data'] = stream_get_contents($r['data']);
    return $r;
}

const SCHEMA_VERSION = '3';

function migrate(PDO $pdo): void {
    $drv = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
    $pg = $drv === 'pgsql'; $my = $drv === 'mysql';
    // Skip the schema work on every request once it's in place.
    try { if ($pdo->query("SELECT svalue FROM settings WHERE skey = 'schema'")->fetchColumn() === SCHEMA_VERSION) return; } catch (Throwable) {}
    $PK = $pg ? 'SERIAL PRIMARY KEY' : ($my ? 'INT AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT');
    $BLOB = $pg ? 'BYTEA' : ($my ? 'LONGBLOB' : 'BLOB');
    $TS = $pg ? 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP' : ($my ? 'DATETIME DEFAULT CURRENT_TIMESTAMP' : 'TEXT DEFAULT CURRENT_TIMESTAMP');
    $BIG = $pg || $my ? 'BIGINT' : 'INTEGER';
    $END = $my ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '';
    $stmts = [
        "CREATE TABLE IF NOT EXISTS settings (skey VARCHAR(80) PRIMARY KEY, svalue TEXT)",
        "CREATE TABLE IF NOT EXISTS admins (id $PK, email VARCHAR(190) UNIQUE NOT NULL, password_hash VARCHAR(255) NOT NULL, created_at $TS)",
        "CREATE TABLE IF NOT EXISTS cars (id $PK, slug VARCHAR(190) UNIQUE NOT NULL, title VARCHAR(220) NOT NULL, brand VARCHAR(80) NOT NULL,
            year INTEGER, price $BIG NOT NULL DEFAULT 0, \"condition\" VARCHAR(40), category VARCHAR(40), fuel VARCHAR(40), transmission VARCHAR(40),
            mileage VARCHAR(60), engine VARCHAR(60), color VARCHAR(60), location VARCHAR(160), description TEXT, badge VARCHAR(40),
            featured INTEGER DEFAULT 0, status VARCHAR(20) DEFAULT 'available', views INTEGER DEFAULT 0, created_at $TS)",
        "CREATE TABLE IF NOT EXISTS media (id $PK, mime VARCHAR(60), data $BLOB, created_at $TS)",
        "CREATE TABLE IF NOT EXISTS car_images (id $PK, car_id INTEGER NOT NULL REFERENCES cars(id) ON DELETE CASCADE, src TEXT, media_id INTEGER, sort INTEGER DEFAULT 0)",
        "CREATE TABLE IF NOT EXISTS enquiries (id $PK, type VARCHAR(20) NOT NULL, car_id INTEGER, name VARCHAR(160), email VARCHAR(190), phone VARCHAR(60),
            subject VARCHAR(200), message TEXT, preferred_date VARCHAR(40), status VARCHAR(20) DEFAULT 'new', created_at $TS)",
        "CREATE TABLE IF NOT EXISTS testimonials (id $PK, quote TEXT, name VARCHAR(120), city VARCHAR(80), sort INTEGER DEFAULT 0)",
        "CREATE TABLE IF NOT EXISTS gallery (id $PK, kind VARCHAR(10) NOT NULL, title VARCHAR(160), caption TEXT, car_id INTEGER,
            url TEXT, storage_key TEXT, poster_url TEXT, poster_key TEXT, embed_url TEXT, provider VARCHAR(20), mime VARCHAR(60),
            size_bytes $BIG, duration INTEGER, width INTEGER, height INTEGER, featured INTEGER DEFAULT 0, sort $BIG DEFAULT 0, created_at $TS)",
    ];
    foreach ($stmts as $sql) $pdo->exec($sql . $END);

    $seeded = $pdo->query("SELECT svalue FROM settings WHERE skey = 'seeded'")->fetchColumn();
    if (!$seeded) seed($pdo);

    if (!(int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn()) {
        $email = getenv('ADMIN_EMAIL') ?: 'admin@fdglm.com';
        $pass = getenv('ADMIN_PASSWORD') ?: 'ChangeMe@123';
        $s = $pdo->prepare('INSERT INTO admins (email, password_hash) VALUES (?, ?)');
        $s->execute([strtolower($email), password_hash($pass, PASSWORD_DEFAULT)]);
    }
    $pdo->prepare('DELETE FROM settings WHERE skey = ?')->execute(['schema']);
    $pdo->prepare('INSERT INTO settings (skey, svalue) VALUES (?, ?)')->execute(['schema', SCHEMA_VERSION]);
}

function seed(PDO $pdo): void {
    $data = require __DIR__ . '/seed.php';
    $pdo->beginTransaction();
    $set = $pdo->prepare('INSERT INTO settings (skey, svalue) VALUES (?, ?)');
    foreach ($data['settings'] as $k => $v) $set->execute([$k, $v]);
    $set->execute(['hero', local_or_remote($data['hero'])]);

    $insCar = $pdo->prepare('INSERT INTO cars (slug,title,brand,year,price,"condition",category,fuel,transmission,mileage,engine,color,location,description,badge,featured,status)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
    $insImg = $pdo->prepare('INSERT INTO car_images (car_id, src, sort) VALUES (?, ?, ?)');
    $loc = $data['settings']['showroom'];
    foreach (array_reverse($data['cars']) as $c) {
        $insCar->execute([slugify($c['title']), $c['title'], $c['brand'], $c['year'], $c['price'], $c['condition'], $c['category'], $c['fuel'],
            $c['transmission'], $c['mileage'], $c['engine'], $c['color'], $loc, $c['description'], $c['badge'], $c['featured'], 'available']);
        $id = (int)($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'pgsql' ? $pdo->query("SELECT currval(pg_get_serial_sequence('cars','id'))")->fetchColumn() : $pdo->lastInsertId());
        foreach ($c['images'] as $i => $u) $insImg->execute([$id, local_or_remote($u), $i]);
    }
    $t = $pdo->prepare('INSERT INTO testimonials (quote, name, city, sort) VALUES (?, ?, ?, ?)');
    foreach ($data['testimonials'] as $i => [$q, $n, $city]) $t->execute([$q, $n, $city, $i]);
    $set->execute(['seeded', date('c')]);
    $pdo->commit();
}

/** Seed images are downloaded into public/uploads/seed at build time; fall back to the remote URL. */
function local_or_remote(string $url): string {
    $name = seed_filename($url);
    return is_file(PUB . '/uploads/seed/' . $name) ? '/uploads/seed/' . $name : $url;
}
function seed_filename(string $url): string {
    $path = parse_url($url, PHP_URL_PATH);
    $base = basename($path);
    if (!preg_match('/\.(jpe?g|png|webp)$/i', $base)) $base .= '.jpg';
    return $base;
}

function load_settings(): array {
    $out = [];
    foreach (db_all('SELECT skey, svalue FROM settings') as $r) $out[$r['skey']] = (string)$r['svalue'];
    return $out;
}
