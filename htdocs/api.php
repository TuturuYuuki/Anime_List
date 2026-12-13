<?php
require_once 'db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const WEBAUTHN_RP_ID = 'yuuki-anime.rf.gd';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

if ($action === 'image_proxy') {
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: public, max-age=604800');
    header('Referrer-Policy: no-referrer');
} elseif ($action === 'export_mal_xml' || $action === 'export_vault_json') {
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
} else {
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0, no-transform');
    header('Pragma: no-cache');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

$allowedOrigins = [
    'https://yuuki-anime.rf.gd',
    'http://localhost',
    'http://localhost'
];

$requestOrigin = $_SERVER['HTTP_ORIGIN'] ?? '';
$isLocalDevOrigin = false;
if ($requestOrigin !== '') {
    $isLocalDevOrigin = (bool)preg_match(
        '#^https?://(localhost|127\.0\.0\.1|(?:\d{1,3}\.){3}\d{1,3}|[a-z0-9\-]+\.test)(:\d+)?$#i',
        $requestOrigin
    );
}

if ($requestOrigin !== '' && (in_array($requestOrigin, $allowedOrigins, true) || $isLocalDevOrigin)) {
    header('Access-Control-Allow-Origin: ' . $requestOrigin);
} elseif ($requestOrigin !== '' && isset($_SERVER['HTTP_HOST']) && stripos($requestOrigin, $_SERVER['HTTP_HOST']) !== false) {
    header('Access-Control-Allow-Origin: ' . $requestOrigin);
} else {
    header('Access-Control-Allow-Origin: https://yuuki-anime.rf.gd');
}
header('Access-Control-Allow-Credentials: true');

function isPrivateOrLocalHost(string $host): bool {
    $hostLower = strtolower($host);
    if (in_array($hostLower, ['localhost', '127.0.0.1', '::1'], true)) {
        return true;
    }

    if (filter_var($hostLower, FILTER_VALIDATE_IP)) {
        return !filter_var(
            $hostLower,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
        );
    }

    return false;
}

function hasColumn(PDO $db, string $table, string $column): bool {
    $stmt = $db->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?");
    $stmt->execute([$table, $column]);
    return ((int)$stmt->fetchColumn() > 0);
}

function ensureColumn(PDO $db, string $table, string $column, string $definition): void {
    if (hasColumn($db, $table, $column)) return;
    $db->exec("ALTER TABLE `{$table}` ADD COLUMN `{$column}` {$definition}");
}

function ensureCoreSchema(PDO $db): void {
    static $ready = false;
    if ($ready) return;

    ensureColumn($db, 'animes', 'user_id', 'INT NULL');
    ensureColumn($db, 'animes', 'genres', 'TEXT NULL');
    ensureColumn($db, 'animes', 'is_fav', 'TINYINT(1) NOT NULL DEFAULT 0');
    ensureColumn($db, 'animes', 'sort_order', 'INT NOT NULL DEFAULT 0');
    ensureColumn($db, 'animes', 'fav_marked_at', 'DATETIME NULL DEFAULT NULL');

    ensureColumn($db, 'waifus', 'user_id', 'INT NULL');
    ensureColumn($db, 'waifus', 'official_pict_url', 'VARCHAR(500) NULL');
    ensureColumn($db, 'waifus', 'sort_order', 'INT NOT NULL DEFAULT 0');
    ensureColumn($db, 'waifus', 'fav_marked_at', 'DATETIME NULL DEFAULT NULL');

    $db->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100) NOT NULL,
        email VARCHAR(190) NOT NULL,
        password_hash VARCHAR(255) NOT NULL,
        profile_pict VARCHAR(500) DEFAULT NULL,
        bio TEXT DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uq_users_username (username),
        UNIQUE KEY uq_users_email (email)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    ensureColumn($db, 'users', 'password_changed_at', 'DATETIME NULL DEFAULT NULL');

    $db->exec("CREATE TABLE IF NOT EXISTS user_credentials (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        credential_id VARCHAR(255) NOT NULL,
        public_key TEXT NULL,
        sign_count BIGINT NOT NULL DEFAULT 0,
        transports VARCHAR(255) DEFAULT NULL,
        aaguid VARCHAR(64) DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        last_used_at TIMESTAMP NULL DEFAULT NULL,
        UNIQUE KEY uq_user_credentials_credential_id (credential_id),
        INDEX idx_user_credentials_user_id (user_id),
        CONSTRAINT fk_user_credentials_user FOREIGN KEY (user_id)
            REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $db->exec("CREATE TABLE IF NOT EXISTS password_reset_tokens (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        token VARCHAR(128) NOT NULL,
        expires_at DATETIME NOT NULL,
        used_at DATETIME NULL DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uq_password_reset_token (token),
        INDEX idx_password_reset_user_id (user_id),
        CONSTRAINT fk_password_reset_user FOREIGN KEY (user_id)
            REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $ready = true;
}

function ensureAppSettingsTable(PDO $db): void {
    static $ready = false;
    if ($ready) return;

    $db->exec("CREATE TABLE IF NOT EXISTS app_settings (
        setting_key VARCHAR(190) PRIMARY KEY,
        setting_value TEXT NULL,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $ready = true;
}

function ensureWaifuGalleryTable(PDO $db): void {
    static $ready = false;
    if ($ready) return;

    $db->exec("CREATE TABLE IF NOT EXISTS waifu_gallery (
        id INT AUTO_INCREMENT PRIMARY KEY,
        waifu_id INT NOT NULL,
        image_path VARCHAR(500) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_waifu_id (waifu_id),
        CONSTRAINT fk_waifu_gallery_waifu FOREIGN KEY (waifu_id)
            REFERENCES waifus(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $ready = true;
}

function normalizeUploadPath(?string $path): ?string {
    if (!$path) return null;

    $clean = parse_url($path, PHP_URL_PATH);
    if (!is_string($clean) || $clean === '') return null;

    $clean = ltrim(str_replace('\\', '/', $clean), '/');
    if (strpos($clean, UPLOAD_URL) !== 0) return null;

    return $clean;
}

function deleteLocalUploadFile(?string $path): void {
    $normalized = normalizeUploadPath($path);
    if (!$normalized) return;

    $base = realpath(UPLOAD_DIR);
    if ($base === false) return;

    $target = realpath(__DIR__ . '/' . $normalized);
    if ($target === false || strpos($target, $base) !== 0 || !is_file($target)) return;

    @unlink($target);
}

function getSetting(PDO $db, string $key, ?string $default = null): ?string {
    ensureAppSettingsTable($db);
    $stmt = $db->prepare("SELECT setting_value FROM app_settings WHERE setting_key = ? LIMIT 1");
    $stmt->execute([$key]);
    $value = $stmt->fetchColumn();
    return ($value === false || $value === null || $value === '') ? $default : (string)$value;
}

function setSetting(PDO $db, string $key, string $value): void {
    ensureAppSettingsTable($db);
    $stmt = $db->prepare("INSERT INTO app_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
    $stmt->execute([$key, $value]);
}

function userSettingKey(int $userId, string $suffix): string {
    return 'user_' . $userId . '_' . $suffix;
}

function bumpSyncVersion(PDO $db, int $userId, string $type): void {
    ensureAppSettingsTable($db);
    $key = userSettingKey($userId, 'sync_version_' . $type);
    $stmt = $db->prepare("INSERT INTO app_settings (setting_key, setting_value) VALUES (?, '1') ON DUPLICATE KEY UPDATE setting_value = CAST(COALESCE(NULLIF(setting_value, ''), '0') AS UNSIGNED) + 1");
    $stmt->execute([$key]);
}

function getSyncVersion(PDO $db, int $userId, string $type): int {
    $value = getSetting($db, userSettingKey($userId, 'sync_version_' . $type), '0');
    return (int)$value;
}

function getCurrentUserId(): ?int {
    return isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
}

function getPasswordVersion(PDO $db, int $userId): string {
    $stmt = $db->prepare("SELECT COALESCE(UNIX_TIMESTAMP(password_changed_at), UNIX_TIMESTAMP(created_at), 0) FROM users WHERE id = ? LIMIT 1");
    $stmt->execute([$userId]);
    $value = $stmt->fetchColumn();
    return ($value === false || $value === null) ? '0' : (string)$value;
}

function attachSessionForUser(PDO $db, int $userId): void {
    $_SESSION['user_id'] = $userId;
    $_SESSION['password_version'] = getPasswordVersion($db, $userId);
}

function invalidateSessionState(): void {
    $_SESSION = [];
    session_unset();
}

function isSessionPasswordVersionValid(PDO $db, int $userId): bool {
    $current = getPasswordVersion($db, $userId);
    $sessionVersion = isset($_SESSION['password_version']) ? (string)$_SESSION['password_version'] : '';

    // Backward compatibility for existing sessions created before password_version was tracked.
    if ($sessionVersion === '') {
        $_SESSION['password_version'] = $current;
        return true;
    }

    return hash_equals($current, $sessionVersion);
}

function requireAuth(?PDO $db = null): int {
    $userId = getCurrentUserId();
    if (!$userId) {
        jsonResponse(['success' => false, 'message' => 'Unauthorized'], 401);
    }

    $conn = $db ?: getDB();
    if (!isSessionPasswordVersionValid($conn, $userId)) {
        invalidateSessionState();
        jsonResponse([
            'success' => false,
            'message' => 'Password akun berubah. Silakan login ulang.',
            'reason' => 'password_changed'
        ], 401);
    }

    return $userId;
}

function getUserById(PDO $db, int $id): ?array {
    $stmt = $db->prepare("SELECT id, username, email, profile_pict, bio, created_at FROM users WHERE id = ? LIMIT 1");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function getJsonBody(): array {
    $raw = file_get_contents('php://input');
    if (!$raw) return [];
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function b64url(string $bin): string {
    return rtrim(strtr(base64_encode($bin), '+/', '-_'), '=');
}

function randomChallenge(): string {
    return b64url(random_bytes(32));
}

function normalizeCredentialId(string $credentialId): string {
    return trim($credentialId);
}

function normalizeResetToken(string $token): string {
    $normalized = strtoupper(trim($token));
    return preg_replace('/[^A-Z0-9]/', '', $normalized) ?? '';
}

function getWebAuthnRpId(): string {
    return WEBAUTHN_RP_ID;
}

function fetchJsonFromUrl(string $url, array $headers = [], int $timeoutSeconds = 15, string $method = 'GET', ?string $payload = null, int $connectTimeoutSeconds = 8): array {
    $defaultHeaders = [
        'Accept: application/json',
        'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126 Safari/537.36',
        'Accept-Language: en-US,en;q=0.9'
    ];

    $requestHeaders = $headers !== [] ? $headers : $defaultHeaders;

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_CONNECTTIMEOUT => $connectTimeoutSeconds,
            CURLOPT_TIMEOUT => $timeoutSeconds,
            CURLOPT_HTTPHEADER => $requestHeaders,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_CUSTOMREQUEST => $method,
        ]);

        if ($payload !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        }

        $body = curl_exec($ch);
        $curlErr = curl_error($ch);
        $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($body === false) {
            return ['ok' => false, 'status' => 0, 'message' => $curlErr !== '' ? $curlErr : 'Gagal menghubungi API eksternal'];
        }

        $decoded = json_decode($body, true);
        if (!is_array($decoded)) {
            return ['ok' => false, 'status' => $status, 'message' => 'Respons API eksternal tidak valid'];
        }

        if ($status >= 400) {
            $message = $decoded['message'] ?? ($decoded['errors'][0]['message'] ?? 'API eksternal mengembalikan error');
            return ['ok' => false, 'status' => $status, 'message' => (string)$message, 'data' => $decoded];
        }

        return ['ok' => true, 'status' => $status, 'data' => $decoded];
    }

    $context = stream_context_create([
        'http' => [
            'method' => $method,
            'timeout' => $timeoutSeconds,
            'header' => implode("\r\n", $requestHeaders),
            'content' => $payload !== null ? $payload : null,
        ]
    ]);

    $body = @file_get_contents($url, false, $context);
    $status = 0;
    if (isset($http_response_header) && is_array($http_response_header)) {
        foreach ($http_response_header as $line) {
            if (preg_match('/HTTP\/\S+\s+(\d{3})/', $line, $m)) {
                $status = (int)$m[1];
                break;
            }
        }
    }

    if ($body === false) {
        return ['ok' => false, 'status' => $status, 'message' => 'Gagal menghubungi API eksternal'];
    }

    $decoded = json_decode($body, true);
    if (!is_array($decoded)) {
        return ['ok' => false, 'status' => $status, 'message' => 'Respons API eksternal tidak valid'];
    }

    if ($status >= 400) {
        $message = $decoded['message'] ?? ($decoded['errors'][0]['message'] ?? 'API eksternal mengembalikan error');
        return ['ok' => false, 'status' => $status, 'message' => (string)$message, 'data' => $decoded];
    }

    return ['ok' => true, 'status' => $status, 'data' => $decoded];
}

function fetchExternalJson(string $url): array {
    $headers = [
        'Accept: application/json',
        'User-Agent: AnimeWaifuVault/1.0 (+https://yuuki-anime.rf.gd)'
    ];

    return fetchJsonFromUrl($url, $headers, 15);
}

function fetchExternalJsonFast(string $url, int $timeoutSeconds = 5, int $connectTimeoutSeconds = 2): array {
    $headers = [
        'Accept: application/json',
        'User-Agent: AnimeWaifuVault/1.0 (+https://yuuki-anime.rf.gd)'
    ];

    return fetchJsonFromUrl($url, $headers, $timeoutSeconds, 'GET', null, $connectTimeoutSeconds);
}

function fetchAniListJson(string $query, array $variables = []): array {
    $payload = json_encode([
        'query' => $query,
        'variables' => $variables,
    ]);

    if ($payload === false) {
        return ['ok' => false, 'status' => 0, 'message' => 'Payload GraphQL tidak valid'];
    }

    $headers = [
        'Content-Type: application/json',
        'Accept: application/json',
        'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126 Safari/537.36'
    ];

    return fetchJsonFromUrl('https://graphql.anilist.co', $headers, 20, 'POST', $payload);
}

function normalizeAniListAnime(array $item): array {
    $title = $item['title']['english'] ?? $item['title']['romaji'] ?? $item['title']['native'] ?? 'Unknown';
    $cover = $item['coverImage']['extraLarge'] ?? $item['coverImage']['large'] ?? $item['coverImage']['medium'] ?? '';
    $genres = array_map(static fn ($genre) => ['name' => (string)$genre], $item['genres'] ?? []);

    return [
        'mal_id' => (int)($item['idMal'] ?? 0),
        'anilist_id' => (int)($item['id'] ?? 0),
        'title' => (string)$title,
        'type' => (string)($item['type'] ?? 'TV'),
        'episodes' => (int)($item['episodes'] ?? 0),
        'images' => ['jpg' => ['image_url' => (string)$cover]],
        'genres' => $genres,
        'score' => $item['averageScore'] ?? null,
    ];
}

function normalizeAniListCharacter(array $item): array {
    $name = $item['name']['full'] ?? $item['name']['native'] ?? $item['name'] ?? 'Unknown';
    $image = $item['image']['large'] ?? $item['image']['medium'] ?? '';

    return [
        'mal_id' => (int)($item['id'] ?? 0),
        'name' => (string)$name,
        'images' => ['jpg' => ['image_url' => (string)$image]],
        'about' => (string)($item['description'] ?? ''),
    ];
}

function searchAnimeFallbackAniList(string $query): array {
    $graphql = <<<'GRAPHQL'
query ($q: String) {
  Page(page: 1, perPage: 25) {
    media(search: $q, type: ANIME) {
      id
      idMal
      title { romaji english native }
      type
      episodes
      genres
      coverImage { extraLarge large medium }
      averageScore
    }
  }
}
GRAPHQL;

    $result = fetchAniListJson($graphql, ['q' => $query]);
    if (!$result['ok']) {
        return ['ok' => false, 'message' => $result['message'] ?? 'AniList fallback gagal'];
    }

    $items = $result['data']['data']['Page']['media'] ?? [];
    if ((!is_array($items) || $items === []) && function_exists('buildAniListTitleSearchVariants')) {
        $variants = buildAniListTitleSearchVariants($query);
        foreach ($variants as $altQ) {
            if (mb_strtolower($altQ, 'UTF-8') === mb_strtolower(trim($query), 'UTF-8')) continue;
            $retry = fetchAniListJson($graphql, ['q' => $altQ]);
            $retryItems = $retry['data']['data']['Page']['media'] ?? [];
            if ($retry['ok'] && is_array($retryItems) && $retryItems !== []) {
                $items = $retryItems;
                break;
            }
        }
    }
    $normalized = array_map('normalizeAniListAnime', is_array($items) ? $items : []);

    return ['ok' => true, 'data' => $normalized];
}

function searchWaifuFallbackAniList(string $query): array {
    $graphql = <<<'GRAPHQL'
query ($q: String) {
  Page(page: 1, perPage: 25) {
    characters(search: $q) {
      id
      name { full native }
      image { large medium }
      description
    }
  }
}
GRAPHQL;

    $result = fetchAniListJson($graphql, ['q' => $query]);
    if (!$result['ok']) {
        return ['ok' => false, 'message' => $result['message'] ?? 'AniList fallback gagal'];
    }

    $items = $result['data']['data']['Page']['characters'] ?? [];
    $normalized = array_map('normalizeAniListCharacter', $items);

    return ['ok' => true, 'data' => $normalized];
}

function searchCharacterFullFallbackAniList(int $charId): array {
    $graphql = <<<'GRAPHQL'
query ($id: Int) {
  Character(id: $id) {
    id
    name { full native }
    description
    image { large medium }
    media(page: 1, perPage: 10) {
      nodes {
        type
        title { romaji english native }
      }
    }
  }
}
GRAPHQL;

    $result = fetchAniListJson($graphql, ['id' => $charId]);
    if (!$result['ok']) {
        return ['ok' => false, 'message' => $result['message'] ?? 'AniList detail fallback gagal'];
    }

    $data = $result['data']['data']['Character'] ?? null;
    if (!$data) {
        return ['ok' => false, 'message' => 'Data karakter tidak ditemukan di AniList'];
    }

    $animeMedia = [];
    $mangaMedia = [];
    foreach (($data['media']['nodes'] ?? []) as $node) {
        $type = (string)($node['type'] ?? '');
        $title = $node['title']['english'] ?? $node['title']['romaji'] ?? $node['title']['native'] ?? 'Unknown';

        if ($type === 'ANIME') {
            $animeMedia[] = ['anime' => ['title' => $title]];
        } elseif ($type === 'MANGA') {
            $mangaMedia[] = ['manga' => ['title' => $title]];
        }
    }

    return ['ok' => true, 'data' => [
        'anime' => $animeMedia,
        'manga' => $mangaMedia,
        'about' => (string)($data['description'] ?? ''),
        'images' => ['jpg' => ['image_url' => $data['image']['large'] ?? $data['image']['medium'] ?? '']],
    ]];
}

function isJikanUnavailableMessage(array $payload): bool {
    $message = strtolower((string)($payload['message'] ?? '') . ' ' . (string)($payload['error'] ?? ''));
    if ($message === '') {
        return false;
    }

    foreach (['failed to connect to myanimelist', 'myanimelist may be down', 'refuses to connect', 'temporarily unavailable', 'jikan is currently unavailable'] as $needle) {
        if (str_contains($message, $needle)) {
            return true;
        }
    }

    return false;
}

function searchAnimeFallback(string $query): array {
    $fallback = searchAnimeFallbackAniList($query);
    if ($fallback['ok']) {
        return $fallback;
    }

    return ['ok' => false, 'message' => $fallback['message'] ?? 'Semua sumber pencarian anime sedang tidak tersedia'];
}

function searchWaifuFallback(string $query): array {
    $fallback = searchWaifuFallbackAniList($query);
    if ($fallback['ok']) {
        return $fallback;
    }

    return ['ok' => false, 'message' => $fallback['message'] ?? 'Semua sumber pencarian waifu sedang tidak tersedia'];
}

function searchCharacterFullFallback(int $charId): array {
    $fallback = searchCharacterFullFallbackAniList($charId);
    if ($fallback['ok']) {
        return $fallback;
    }

    return ['ok' => false, 'message' => $fallback['message'] ?? 'Semua sumber detail karakter sedang tidak tersedia'];
}

function formatJikanCharacterDisplayName(string $rawName): string {
    $trimmed = trim($rawName);
    if ($trimmed === '') return 'Unknown';
    if (substr_count($trimmed, ',') === 1) {
        $parts = array_map('trim', explode(',', $trimmed, 2));
        if ($parts[0] !== '' && ($parts[1] ?? '') !== '') {
            return $parts[1] . ' ' . $parts[0];
        }
    }
    return $trimmed;
}

function normalizeAnimeTitleExact(string $title): string {
    $collapsed = preg_replace('/\s+/u', ' ', trim($title)) ?? trim($title);
    return mb_strtolower($collapsed, 'UTF-8');
}

function normalizeAnimeTitleLoose(string $title): string {
    $lower = mb_strtolower(trim($title), 'UTF-8');
    $clean = preg_replace('/[^\p{L}\p{N}]+/u', ' ', $lower) ?? $lower;
    return trim(preg_replace('/\s+/u', ' ', $clean) ?? $clean);
}

function extractMalAnimeImageKey(string $url): string {
    if ($url === '') return '';
    if (preg_match('#/images/anime/(\d+/\d+)#i', $url, $m)) {
        return $m[1];
    }
    return '';
}

function normalizeJikanAnimeCharacters(array $rawList, int $limit = 50): array {
    $mainList = [];
    $supportList = [];
    $seen = [];

    foreach ($rawList as $entry) {
        if (!is_array($entry)) continue;
        $char = $entry['character'] ?? null;
        if (!is_array($char)) continue;

        $charId = (int)($char['mal_id'] ?? 0);
        if ($charId <= 0 || isset($seen[$charId])) continue;
        $seen[$charId] = true;

        $rawRole = strtolower(trim((string)($entry['role'] ?? 'Supporting')));
        $role = ($rawRole === 'main') ? 'Main' : 'Supporting';
        $img = (string)($char['images']['jpg']['image_url'] ?? $char['images']['webp']['image_url'] ?? '');
        $rawName = trim((string)($char['name'] ?? ''));
        $displayName = formatJikanCharacterDisplayName($rawName);
        $aliases = [];
        if ($rawName !== '' && $rawName !== $displayName) {
            $aliases[] = $rawName;
        }

        $item = [
            'char_id' => $charId,
            'source' => 'jikan',
            'name' => $displayName,
            'aliases' => $aliases,
            'role' => $role,
            'image_url' => $img,
        ];

        if ($role === 'Main') {
            $mainList[] = $item;
        } else {
            $supportList[] = $item;
        }
    }

    return array_slice(array_merge($mainList, $supportList), 0, $limit);
}

function normalizeAniListMediaCharacters(array $edges, int $limit = 50): array {
    $mainList = [];
    $supportList = [];
    $seen = [];

    foreach ($edges as $edge) {
        if (!is_array($edge)) continue;
        $node = $edge['node'] ?? null;
        if (!is_array($node)) continue;

        $charId = (int)($node['id'] ?? 0);
        if ($charId <= 0 || isset($seen[$charId])) continue;
        $seen[$charId] = true;

        $rawRole = strtoupper(trim((string)($edge['role'] ?? 'SUPPORTING')));
        $role = ($rawRole === 'MAIN') ? 'Main' : 'Supporting';
        $name = trim((string)($node['name']['full'] ?? $node['name']['native'] ?? 'Unknown'));
        $img = (string)($node['image']['large'] ?? $node['image']['medium'] ?? '');

        $aliases = [];
        $nativeName = trim((string)($node['name']['native'] ?? ''));
        if ($nativeName !== '' && $nativeName !== $name) {
            $aliases[] = $nativeName;
        }
        $altList = $node['name']['alternative'] ?? [];
        if (is_array($altList)) {
            foreach ($altList as $alt) {
                $altTrim = trim((string)$alt);
                if ($altTrim === '') continue;
                $aliases[] = $altTrim;
                $strippedParen = trim((string)preg_replace('/\s*\([^)]*\)\s*/u', ' ', $altTrim));
                if ($strippedParen !== '' && $strippedParen !== $altTrim) {
                    $aliases[] = $strippedParen;
                }
            }
        }
        $aliases = array_values(array_unique($aliases));

        $item = [
            'char_id' => $charId,
            'source' => 'anilist',
            'name' => $name !== '' ? $name : 'Unknown',
            'aliases' => $aliases,
            'role' => $role,
            'image_url' => $img,
        ];

        if ($role === 'Main') {
            $mainList[] = $item;
        } else {
            $supportList[] = $item;
        }
    }

    return array_slice(array_merge($mainList, $supportList), 0, $limit);
}

function buildAniListTitleSearchVariants(string $title): array {
    $raw = trim($title);
    if ($raw === '') return [];

    $clean = preg_replace('/["“”„‟\'`※★☆♦♥\[\]]+/u', ' ', $raw) ?? $raw;
    $clean = trim(preg_replace('/\s+/u', ' ', $clean) ?? $clean);

    $candidates = [];
    if ($clean !== '') {
        $candidates[] = $clean;
    }

    // Jika ada sub-judul utama sebelum ':', ' - ', ' ~', atau '('
    $splitParts = preg_split('/\s*(?::| - | – | — | ~|\()\s*/u', $clean);
    if (is_array($splitParts) && isset($splitParts[0])) {
        $prefix = trim($splitParts[0]);
        if ($prefix !== '' && mb_strlen($prefix, 'UTF-8') >= 4) {
            $candidates[] = $prefix;
        }
    }

    // Jika judul asli punya kata dalam tanda kutip / kurung siku (misal "Wajutsushi" atau "Omae Gotoki...")
    if (preg_match('/["“”\[]([^"“”\]]{3,60})["”\]]/u', $raw, $qm)) {
        $quoted = trim(preg_replace('/\s+/u', ' ', $qm[1]) ?? $qm[1]);
        $qWords = array_values(array_filter(explode(' ', $quoted)));
        if (count($qWords) >= 1 && count($qWords) <= 3) {
            $candidates[] = $quoted;
        } elseif (count($qWords) > 3) {
            $candidates[] = implode(' ', array_slice($qWords, 0, 3));
        }
    }

    $words = array_values(array_filter(explode(' ', $clean)));
    $wordCount = count($words);
    if ($wordCount >= 5) {
        $candidates[] = implode(' ', array_slice($words, 0, 4));
    }
    if ($wordCount >= 4) {
        $candidates[] = implode(' ', array_slice($words, 0, 3));
        $candidates[] = implode(' ', array_slice($words, -3));
    } elseif ($wordCount === 3) {
        $candidates[] = implode(' ', array_slice($words, 0, 2));
    }

    // Dedup case-insensitive, maksimal 5 varian agar 1 request GraphQL tetap sangat ringan
    $unique = [];
    $seen = [];
    foreach ($candidates as $cand) {
        $c = trim($cand);
        if ($c === '' || mb_strlen($c, 'UTF-8') < 2) continue;
        $key = mb_strtolower($c, 'UTF-8');
        if (isset($seen[$key])) continue;
        $seen[$key] = true;
        $unique[] = $c;
        if (count($unique) >= 5) break;
    }

    return $unique;
}

function scoreAnimeTitleCandidate(array $candidateTitles, string $targetTitle, int $candidateEps = 0, int $epsHint = 0): int {
    $targetExact = normalizeAnimeTitleExact($targetTitle);
    $targetLoose = normalizeAnimeTitleLoose($targetTitle);
    if ($targetExact === '') return 0;

    $targetCompact = str_replace(' ', '', $targetLoose);
    $targetParticleCompact = str_replace(' ', '', (string)(preg_replace('/\bwo\b/u', 'o', $targetLoose) ?? $targetLoose));

    $bestTitleScore = 0;
    foreach ($candidateTitles as $candRaw) {
        $candStr = trim((string)$candRaw);
        if ($candStr === '') continue;

        $candExact = normalizeAnimeTitleExact($candStr);
        $candLoose = normalizeAnimeTitleLoose($candStr);
        $candCompact = str_replace(' ', '', $candLoose);
        $candParticleCompact = str_replace(' ', '', (string)(preg_replace('/\bwo\b/u', 'o', $candLoose) ?? $candLoose));

        if ($candExact === $targetExact) {
            $bestTitleScore = max($bestTitleScore, 500);
        } elseif ($targetLoose !== '' && $candLoose === $targetLoose) {
            $bestTitleScore = max($bestTitleScore, 460);
        } elseif ($targetCompact !== '' && mb_strlen($targetCompact, 'UTF-8') >= 5 && (
            $candCompact === $targetCompact ||
            ($targetParticleCompact !== '' && $candParticleCompact === $targetParticleCompact)
        )) {
            // Mengatasi perbedaan spasi/tanda hubung romanisasi MAL vs AniList
            // contoh: "Omouna" vs "Omou na", "Shienshoku" vs "Shien-shoku", "Kiyoubinbou" vs "Kiyou Binbou", "node" vs "no de"
            $bestTitleScore = max($bestTitleScore, 450);
        } elseif (str_starts_with($candExact, $targetExact) || str_starts_with($targetExact, $candExact)) {
            $bestTitleScore = max($bestTitleScore, 95);
        } elseif ($targetCompact !== '' && mb_strlen($targetCompact, 'UTF-8') >= 10 && mb_strlen($candCompact, 'UTF-8') >= 10 && (
            str_starts_with($candCompact, $targetCompact) || str_starts_with($targetCompact, $candCompact)
        )) {
            $bestTitleScore = max($bestTitleScore, 85);
        } elseif ($targetLoose !== '' && (str_contains($candLoose, $targetLoose) || str_contains($targetLoose, $candLoose))) {
            $bestTitleScore = max($bestTitleScore, 45);
        }
    }

    if ($bestTitleScore > 0 && $epsHint > 0 && $candidateEps > 0 && $candidateEps === $epsHint) {
        $bestTitleScore += 80;
    }

    return $bestTitleScore;
}

function pickBestJikanAnimeMatch(array $items, string $targetTitle, string $imageHint = '', int $epsHint = 0): ?array {
    if ($items === []) return null;

    $hintImgKey = extractMalAnimeImageKey($imageHint);
    $bestItem = null;
    $bestScore = -1;

    foreach ($items as $idx => $item) {
        if (!is_array($item)) continue;

        $titles = [
            $item['title'] ?? '',
            $item['title_english'] ?? '',
            $item['title_japanese'] ?? '',
        ];
        if (isset($item['titles']) && is_array($item['titles'])) {
            foreach ($item['titles'] as $tObj) {
                if (is_array($tObj) && isset($tObj['title'])) {
                    $titles[] = $tObj['title'];
                }
            }
        }
        if (isset($item['title_synonyms']) && is_array($item['title_synonyms'])) {
            foreach ($item['title_synonyms'] as $syn) {
                $titles[] = $syn;
            }
        }

        $score = scoreAnimeTitleCandidate($titles, $targetTitle, (int)($item['episodes'] ?? 0), $epsHint);

        if ($hintImgKey !== '') {
            $candImg = (string)($item['images']['jpg']['image_url'] ?? $item['images']['jpg']['large_image_url'] ?? '');
            if (extractMalAnimeImageKey($candImg) === $hintImgKey) {
                $score += 1000;
            }
        }

        // Tie-breaker: prefer earlier Jikan rank
        $adjustedScore = ($score * 100) - (int)$idx;
        if ($adjustedScore > $bestScore) {
            $bestScore = $adjustedScore;
            $bestItem = $item;
        }
    }

    return $bestItem;
}

function extractAniListMediaTitles(array $media): array {
    $titles = [
        trim((string)($media['title']['romaji'] ?? '')),
        trim((string)($media['title']['english'] ?? '')),
        trim((string)($media['title']['native'] ?? '')),
    ];
    if (isset($media['synonyms']) && is_array($media['synonyms'])) {
        foreach ($media['synonyms'] as $syn) {
            $titles[] = trim((string)$syn);
        }
    }
    return array_values(array_unique(array_filter($titles, static fn($t) => $t !== '')));
}

function extractAniListCombinedEdges(array $media): array {
    $e1 = $media['c1']['edges'] ?? ($media['characters']['edges'] ?? []);
    $e2 = $media['c2']['edges'] ?? [];
    return array_merge(is_array($e1) ? $e1 : [], is_array($e2) ? $e2 : []);
}

function fetchAnimeCharactersFromAniList(int $malId = 0, int $anilistId = 0, string $title = '', int $epsHint = 0): array {
    if ($malId > 0) {
        $graphqlByMal = <<<'GRAPHQL'
query ($idMal: Int) {
  Media(idMal: $idMal, type: ANIME) {
    id
    idMal
    title { romaji english native }
    synonyms
    c1: characters(page: 1, perPage: 25, sort: [ROLE, FAVOURITES_DESC]) {
      edges {
        role
        node {
          id
          name { full native alternative }
          image { large medium }
        }
      }
    }
    c2: characters(page: 2, perPage: 25, sort: [ROLE, FAVOURITES_DESC]) {
      edges {
        role
        node {
          id
          name { full native alternative }
          image { large medium }
        }
      }
    }
  }
}
GRAPHQL;
        $res = fetchAniListJson($graphqlByMal, ['idMal' => $malId]);
        $media = $res['data']['data']['Media'] ?? null;
        if ($res['ok'] && is_array($media)) {
            return [
                'ok' => true,
                'mal_id' => (int)($media['idMal'] ?? $malId),
                'anilist_id' => (int)($media['id'] ?? 0),
                'anime_titles' => extractAniListMediaTitles($media),
                'source' => 'anilist',
                'data' => normalizeAniListMediaCharacters(extractAniListCombinedEdges($media)),
            ];
        }
    }

    if ($anilistId > 0) {
        $graphqlById = <<<'GRAPHQL'
query ($id: Int) {
  Media(id: $id, type: ANIME) {
    id
    idMal
    title { romaji english native }
    synonyms
    c1: characters(page: 1, perPage: 25, sort: [ROLE, FAVOURITES_DESC]) {
      edges {
        role
        node {
          id
          name { full native alternative }
          image { large medium }
        }
      }
    }
    c2: characters(page: 2, perPage: 25, sort: [ROLE, FAVOURITES_DESC]) {
      edges {
        role
        node {
          id
          name { full native alternative }
          image { large medium }
        }
      }
    }
  }
}
GRAPHQL;
        $res = fetchAniListJson($graphqlById, ['id' => $anilistId]);
        $media = $res['data']['data']['Media'] ?? null;
        if ($res['ok'] && is_array($media)) {
            return [
                'ok' => true,
                'mal_id' => (int)($media['idMal'] ?? 0),
                'anilist_id' => (int)($media['id'] ?? $anilistId),
                'anime_titles' => extractAniListMediaTitles($media),
                'source' => 'anilist',
                'data' => normalizeAniListMediaCharacters(extractAniListCombinedEdges($media)),
            ];
        }
    }

    if ($title !== '') {
        $variants = buildAniListTitleSearchVariants($title);
        if ($variants === []) {
            return ['ok' => true, 'mal_id' => 0, 'anilist_id' => 0, 'anime_titles' => [], 'source' => 'anilist', 'data' => []];
        }

        $varDefs = [];
        $pageBlocks = [];
        $variables = [];
        $mediaSelection = <<<'GRAPHQL_FIELDS'
      id
      idMal
      title { romaji english native }
      synonyms
      episodes
      c1: characters(page: 1, perPage: 25, sort: [ROLE, FAVOURITES_DESC]) {
        edges {
          role
          node {
            id
            name { full native alternative }
            image { large medium }
          }
        }
      }
      c2: characters(page: 2, perPage: 25, sort: [ROLE, FAVOURITES_DESC]) {
        edges {
          role
          node {
            id
            name { full native alternative }
            image { large medium }
          }
        }
      }
GRAPHQL_FIELDS;

        foreach ($variants as $i => $vQuery) {
            $varName = 'q' . $i;
            $aliasName = 's' . $i;
            $varDefs[] = '$' . $varName . ': String';
            $pageBlocks[] = $aliasName . ': Page(page: 1, perPage: 5) { media(search: $' . $varName . ', type: ANIME) {' . "\n" . $mediaSelection . "\n    } }";
            $variables[$varName] = $vQuery;
        }

        $graphqlSearch = 'query (' . implode(', ', $varDefs) . ") {\n  " . implode("\n  ", $pageBlocks) . "\n}";
        $res = fetchAniListJson($graphqlSearch, $variables);
        if (!$res['ok']) {
            return ['ok' => false, 'message' => $res['message'] ?? 'Gagal memuat daftar karakter dari AniList'];
        }

        $dataRoot = $res['data']['data'] ?? [];
        $mediaList = [];
        $seenMediaIds = [];
        foreach ($variants as $i => $_) {
            $aliasName = 's' . $i;
            $list = $dataRoot[$aliasName]['media'] ?? [];
            if (!is_array($list)) continue;
            foreach ($list as $mItem) {
                if (!is_array($mItem)) continue;
                $mid = (int)($mItem['id'] ?? 0);
                if ($mid <= 0 || isset($seenMediaIds[$mid])) continue;
                $seenMediaIds[$mid] = true;
                $mediaList[] = $mItem;
            }
        }

        if ($mediaList === []) {
            return ['ok' => true, 'mal_id' => 0, 'anilist_id' => 0, 'anime_titles' => [], 'source' => 'anilist', 'data' => []];
        }

        $bestMedia = null;
        $bestScore = -1;
        $bestRawScore = 0;
        foreach ($mediaList as $idx => $cand) {
            $titles = extractAniListMediaTitles($cand);
            $score = scoreAnimeTitleCandidate($titles, $title, (int)($cand['episodes'] ?? 0), $epsHint);
            $adjustedScore = ($score * 100) - (int)$idx;
            if ($adjustedScore > $bestScore) {
                $bestScore = $adjustedScore;
                $bestRawScore = $score;
                $bestMedia = $cand;
            }
        }

        if (is_array($bestMedia) && $bestRawScore >= 45) {
            return [
                'ok' => true,
                'mal_id' => (int)($bestMedia['idMal'] ?? 0),
                'anilist_id' => (int)($bestMedia['id'] ?? 0),
                'anime_titles' => extractAniListMediaTitles($bestMedia),
                'source' => 'anilist',
                'data' => normalizeAniListMediaCharacters(extractAniListCombinedEdges($bestMedia)),
            ];
        }

        return ['ok' => true, 'mal_id' => 0, 'anilist_id' => 0, 'anime_titles' => [], 'source' => 'anilist', 'data' => []];
    }

    return ['ok' => false, 'message' => 'Parameter anime tidak cukup untuk memuat karakter'];
}

function fetchAnimeCharactersCombined(int $malId = 0, int $anilistId = 0, string $title = '', string $imageHint = '', int $epsHint = 0): array {
    $resolvedMalId = $malId;
    $jikanReachable = true;

    if ($resolvedMalId <= 0 && $anilistId <= 0 && $title !== '') {
        $searchUrl = 'https://api.jikan.moe/v4/anime?q=' . rawurlencode($title) . '&limit=10';
        $searchRes = fetchExternalJsonFast($searchUrl, 5, 2);
        if ($searchRes['ok'] && !isJikanUnavailableMessage((array)($searchRes['data'] ?? []))) {
            $items = $searchRes['data']['data'] ?? [];
            if (is_array($items) && $items !== []) {
                $best = pickBestJikanAnimeMatch($items, $title, $imageHint, $epsHint);
                if (is_array($best) && !empty($best['mal_id'])) {
                    $resolvedMalId = (int)$best['mal_id'];
                }
            }
        } else {
            $jikanReachable = false;
        }
    }

    if ($resolvedMalId > 0 && $jikanReachable) {
        $charUrl = 'https://api.jikan.moe/v4/anime/' . $resolvedMalId . '/characters';
        $charRes = fetchExternalJsonFast($charUrl, 5, 2);
        if ($charRes['ok'] && !isJikanUnavailableMessage((array)($charRes['data'] ?? []))) {
            $rawChars = $charRes['data']['data'] ?? [];
            return [
                'ok' => true,
                'mal_id' => $resolvedMalId,
                'anilist_id' => $anilistId,
                'source' => 'jikan',
                'data' => normalizeJikanAnimeCharacters(is_array($rawChars) ? $rawChars : []),
            ];
        }
    }

    return fetchAnimeCharactersFromAniList($resolvedMalId, $anilistId, $title, $epsHint);
}

function mapVaultStatusToMal(string $status): string {
    return match (strtolower(trim($status))) {
        'watching' => 'Watching',
        'completed' => 'Completed',
        'on_hold' => 'On-Hold',
        'dropped' => 'Dropped',
        default => 'Plan to Watch',
    };
}

function mapAnyStatusToVault(string $rawStatus, int $epsWatched = 0, int $epsTotal = 0): string {
    $norm = strtolower(trim($rawStatus));
    $norm = str_replace(['-', '_'], ' ', $norm);
    $norm = trim(preg_replace('/\s+/', ' ', $norm) ?? $norm);

    return match ($norm) {
        '1', 'watching', 'current', 'currently watching', 'repeating', 'menonton', 'sedang ditonton' => 'watching',
        '2', 'completed', 'complete', 'finished', 'selesai', 'tamat' => 'completed',
        '3', 'on hold', 'onhold', 'paused', 'hold', 'ditunda' => 'on_hold',
        '4', 'dropped', 'drop', 'dihentikan' => 'dropped',
        '6', 'plan to watch', 'plantowatch', 'planning', 'plan', 'rencana' => 'plan_to_watch',
        default => ($epsTotal > 0 && $epsWatched >= $epsTotal)
            ? 'completed'
            : ($epsWatched > 0 ? 'watching' : 'plan_to_watch'),
    };
}

function wrapXmlCdata(string $value): string {
    $safe = str_replace(']]>', ']]]]><![CDATA[>', $value);
    return '<![CDATA[' . $safe . ']]>';
}

function formatMalDate(?string $dbDate): string {
    if (!$dbDate) return '0000-00-00';
    $ts = strtotime($dbDate);
    if ($ts === false || $ts <= 0) return '0000-00-00';
    return date('Y-m-d', $ts);
}

function normalizeImportedAnimeRecord(array $raw): ?array {
    $judul = trim((string)(
        $raw['judul']
        ?? $raw['series_title']
        ?? (is_array($raw['title'] ?? null)
            ? ($raw['title']['romaji'] ?? $raw['title']['english'] ?? $raw['title']['native'] ?? '')
            : ($raw['title'] ?? ''))
        ?? ($raw['media']['title']['romaji'] ?? $raw['media']['title']['english'] ?? '')
        ?? ($raw['node']['title'] ?? $raw['anime']['title'] ?? '')
        ?? $raw['name']
        ?? ''
    ));

    if ($judul === '') return null;

    $malId = (int)(
        $raw['mal_id']
        ?? $raw['series_animedb_id']
        ?? $raw['idMal']
        ?? ($raw['media']['idMal'] ?? 0)
        ?? ($raw['node']['id'] ?? $raw['anime']['mal_id'] ?? 0)
    );

    $epsTotal = (int)(
        $raw['eps_total']
        ?? $raw['series_episodes']
        ?? $raw['episodes']
        ?? ($raw['media']['episodes'] ?? 0)
        ?? ($raw['node']['num_episodes'] ?? 0)
    );

    $epsNonton = (int)(
        $raw['eps_nonton']
        ?? $raw['my_watched_episodes']
        ?? $raw['watched_episodes']
        ?? $raw['progress']
        ?? ($raw['list_status']['num_episodes_watched'] ?? 0)
    );

    if ($epsTotal < 0) $epsTotal = 0;
    if ($epsNonton < 0) $epsNonton = 0;
    if ($epsTotal > 0 && $epsNonton > $epsTotal) {
        $epsNonton = $epsTotal;
    }

    $rawStatus = (string)(
        $raw['status']
        ?? $raw['my_status']
        ?? ($raw['list_status']['status'] ?? '')
    );
    $status = mapAnyStatusToVault($rawStatus, $epsNonton, $epsTotal);
    if ($status === 'completed' && $epsTotal > 0 && $epsNonton === 0) {
        $epsNonton = $epsTotal;
    }

    $genresVal = $raw['genres'] ?? ($raw['media']['genres'] ?? ($raw['my_tags'] ?? ''));
    if (is_array($genresVal)) {
        $genreNames = [];
        foreach ($genresVal as $g) {
            if (is_array($g) && isset($g['name'])) {
                $genreNames[] = trim((string)$g['name']);
            } elseif (is_scalar($g)) {
                $genreNames[] = trim((string)$g);
            }
        }
        $genres = implode(', ', array_filter($genreNames, static fn($x) => $x !== ''));
    } else {
        $genres = trim((string)$genresVal);
    }

    $gambar = trim((string)(
        $raw['gambar_path']
        ?? $raw['image_url']
        ?? $raw['cover']
        ?? $raw['image']
        ?? ($raw['images']['jpg']['large_image_url'] ?? $raw['images']['jpg']['image_url'] ?? '')
        ?? ($raw['coverImage']['extraLarge'] ?? $raw['coverImage']['large'] ?? '')
        ?? ($raw['media']['coverImage']['extraLarge'] ?? $raw['media']['coverImage']['large'] ?? '')
        ?? ($raw['node']['main_picture']['large'] ?? $raw['node']['main_picture']['medium'] ?? '')
    ));

    $isFav = !empty($raw['is_fav']) ? 1 : 0;

    return [
        'mal_id' => $malId > 0 ? $malId : null,
        'judul' => $judul,
        'eps_nonton' => $epsNonton,
        'eps_total' => $epsTotal,
        'genres' => $genres !== '' ? $genres : null,
        'gambar_path' => $gambar !== '' ? $gambar : null,
        'status' => $status,
        'is_fav' => $isFav,
    ];
}

function normalizeImportedWaifuRecord(array $raw): ?array {
    $nama = trim((string)(
        $raw['nama']
        ?? (is_array($raw['name'] ?? null) ? ($raw['name']['full'] ?? '') : ($raw['name'] ?? ''))
        ?? $raw['character_name']
        ?? ''
    ));
    if ($nama === '') return null;

    $animeAsal = trim((string)($raw['anime_asal'] ?? $raw['anime'] ?? $raw['origin'] ?? $raw['series'] ?? ''));
    $umur = trim((string)($raw['umur'] ?? $raw['age'] ?? ''));
    $bio = trim((string)($raw['bio'] ?? $raw['about'] ?? $raw['description'] ?? ''));
    $pictPath = trim((string)(
        $raw['pict_path']
        ?? $raw['image_url']
        ?? ($raw['images']['jpg']['image_url'] ?? '')
        ?? ($raw['image']['large'] ?? '')
        ?? ''
    ));
    $officialUrl = trim((string)($raw['official_pict_url'] ?? $pictPath));
    $isFav = !empty($raw['is_fav']) ? 1 : 0;

    return [
        'nama' => $nama,
        'anime_asal' => $animeAsal !== '' ? $animeAsal : null,
        'umur' => $umur !== '' ? $umur : null,
        'bio' => $bio !== '' ? $bio : null,
        'pict_path' => $pictPath !== '' ? $pictPath : null,
        'official_pict_url' => $officialUrl !== '' ? $officialUrl : null,
        'is_fav' => $isFav,
    ];
}

function parseUniversalImportPayload(string $rawBytes): array {
    if ($rawBytes === '') {
        return ['ok' => false, 'message' => 'File kosong'];
    }

    // Dekompresi otomatis jika file .gz / .xml.gz dari MyAnimeList
    if (strlen($rawBytes) >= 2 && substr($rawBytes, 0, 2) === "\x1f\x8b") {
        $decodedGz = @gzdecode($rawBytes);
        if ($decodedGz === false) {
            return ['ok' => false, 'message' => 'Gagal membuka kompresi file .gz'];
        }
        $rawBytes = $decodedGz;
    }

    // Hapus UTF-8 BOM jika ada
    if (str_starts_with($rawBytes, "\xEF\xBB\xBF")) {
        $rawBytes = substr($rawBytes, 3);
    }

    $trimmed = trim($rawBytes);
    if ($trimmed === '') {
        return ['ok' => false, 'message' => 'Isi file kosong'];
    }

    $animes = [];
    $waifus = [];

    // 1. Format XML (MyAnimeList / AniChart / Generic XML)
    if (str_starts_with($trimmed, '<') || str_contains($trimmed, '<myanimelist') || str_contains($trimmed, '<anime>')) {
        $xmlInput = $trimmed;
        if (!str_contains($xmlInput, '<myanimelist') && !preg_match('/^<\?xml/i', $xmlInput)) {
            $xmlInput = "<root>\n" . $xmlInput . "\n</root>";
        }

        $prevXmlErr = libxml_use_internal_errors(true);
        $xml = @simplexml_load_string($xmlInput, 'SimpleXMLElement', LIBXML_NOCDATA | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($prevXmlErr);

        if ($xml === false) {
            return ['ok' => false, 'message' => 'Format XML tidak valid atau rusak'];
        }

        $animeNodes = [];
        if (isset($xml->anime)) {
            foreach ($xml->anime as $node) $animeNodes[] = $node;
        } elseif ($xml->getName() === 'anime') {
            $animeNodes[] = $xml;
        }

        foreach ($animeNodes as $node) {
            $arr = json_decode(json_encode($node), true);
            if (!is_array($arr)) continue;
            // Tangani tag kosong SimpleXML yang menjadi array kosong []
            foreach ($arr as $k => $v) {
                if ($v === []) $arr[$k] = '';
            }
            $norm = normalizeImportedAnimeRecord($arr);
            if ($norm !== null) $animes[] = $norm;
        }

        if (isset($xml->waifu)) {
            foreach ($xml->waifu as $wNode) {
                $arr = json_decode(json_encode($wNode), true);
                if (!is_array($arr)) continue;
                foreach ($arr as $k => $v) {
                    if ($v === []) $arr[$k] = '';
                }
                $normW = normalizeImportedWaifuRecord($arr);
                if ($normW !== null) $waifus[] = $normW;
            }
        }

        return ['ok' => true, 'format' => 'xml', 'animes' => $animes, 'waifus' => $waifus];
    }

    // 2. Format JSON (Vault Backup / AniList / Jikan / Array JSON)
    if (str_starts_with($trimmed, '{') || str_starts_with($trimmed, '[')) {
        $decoded = json_decode($trimmed, true);
        if (!is_array($decoded)) {
            return ['ok' => false, 'message' => 'Format JSON tidak valid'];
        }

        // Vault Full Backup JSON ({ animes: [...], waifus: [...] })
        if (isset($decoded['animes']) || isset($decoded['waifus'])) {
            if (is_array($decoded['animes'] ?? null)) {
                foreach ($decoded['animes'] as $item) {
                    if (!is_array($item)) continue;
                    $norm = normalizeImportedAnimeRecord($item);
                    if ($norm !== null) $animes[] = $norm;
                }
            }
            if (is_array($decoded['waifus'] ?? null)) {
                foreach ($decoded['waifus'] as $wItem) {
                    if (!is_array($wItem)) continue;
                    $normW = normalizeImportedWaifuRecord($wItem);
                    if ($normW !== null) $waifus[] = $normW;
                }
            }
            return ['ok' => true, 'format' => 'json', 'animes' => $animes, 'waifus' => $waifus];
        }

        // AniList MediaListCollection JSON
        $alLists = $decoded['data']['MediaListCollection']['lists']
            ?? $decoded['MediaListCollection']['lists']
            ?? $decoded['lists']
            ?? null;
        if (is_array($alLists)) {
            foreach ($alLists as $listGroup) {
                $entries = $listGroup['entries'] ?? [];
                if (!is_array($entries)) continue;
                foreach ($entries as $entry) {
                    if (!is_array($entry)) continue;
                    $norm = normalizeImportedAnimeRecord($entry);
                    if ($norm !== null) $animes[] = $norm;
                }
            }
            return ['ok' => true, 'format' => 'anilist_json', 'animes' => $animes, 'waifus' => []];
        }

        // Flat array atau { data: [...] }
        $items = isset($decoded['data']) && is_array($decoded['data']) ? $decoded['data'] : $decoded;
        foreach ($items as $item) {
            if (!is_array($item)) continue;
            $looksLikeWaifu = isset($item['anime_asal']) || isset($item['official_pict_url']) ||
                (isset($item['nama']) && !isset($item['judul']) && !isset($item['eps_total']) && !isset($item['series_title']));
            if ($looksLikeWaifu) {
                $normW = normalizeImportedWaifuRecord($item);
                if ($normW !== null) $waifus[] = $normW;
            } else {
                $norm = normalizeImportedAnimeRecord($item);
                if ($norm !== null) $animes[] = $norm;
            }
        }

        return ['ok' => true, 'format' => 'json', 'animes' => $animes, 'waifus' => $waifus];
    }

    // 3. Format CSV / TSV
    $lines = preg_split('/\r\n|\n|\r/', $trimmed);
    if (is_array($lines) && count($lines) >= 2) {
        $headerLine = $lines[0];
        $delim = ',';
        if (substr_count($headerLine, "\t") > substr_count($headerLine, ',')) {
            $delim = "\t";
        } elseif (substr_count($headerLine, ';') > substr_count($headerLine, ',')) {
            $delim = ';';
        }

        $rawHeaders = str_getcsv($headerLine, $delim);
        $headers = array_map(static fn($h) => strtolower(trim((string)$h)), $rawHeaders);
        $isWaifuCsv = in_array('nama', $headers, true) || in_array('anime_asal', $headers, true) || in_array('character_name', $headers, true);

        $lineCount = count($lines);
        for ($i = 1; $i < $lineCount; $i++) {
            $line = trim($lines[$i]);
            if ($line === '') continue;
            $cols = str_getcsv($line, $delim);
            $assoc = [];
            foreach ($headers as $idx => $hKey) {
                if ($hKey === '') continue;
                $assoc[$hKey] = $cols[$idx] ?? '';
            }
            if ($isWaifuCsv) {
                $normW = normalizeImportedWaifuRecord($assoc);
                if ($normW !== null) $waifus[] = $normW;
            } else {
                $norm = normalizeImportedAnimeRecord($assoc);
                if ($norm !== null) $animes[] = $norm;
            }
        }

        if ($animes !== [] || $waifus !== []) {
            return ['ok' => true, 'format' => 'csv', 'animes' => $animes, 'waifus' => $waifus];
        }
    }

    return ['ok' => false, 'message' => 'Format file tidak dikenali. Gunakan file XML (.xml / .xml.gz), JSON, atau CSV.'];
}

$bootstrapDb = getDB();
ensureCoreSchema($bootstrapDb);

$publicActions = [
    'signup',
    'login',
    'forgot_password',
    'reset_password',
    'session_status',
    'search_anime',
    'search_waifu',
    'search_character_full',
    'get_anime_characters',
    'image_proxy',
    'webauthn_begin_login',
    'webauthn_finish_login'
];

if (!in_array($action, $publicActions, true)) {
    requireAuth();
}

switch ($action) {
    case 'image_proxy':
        $rawUrl = trim((string)($_GET['url'] ?? ''));
        if ($rawUrl === '') {
            http_response_code(400);
            exit;
        }

        $decodedUrl = urldecode($rawUrl);
        if (!filter_var($decodedUrl, FILTER_VALIDATE_URL)) {
            http_response_code(400);
            exit;
        }

        $parts = parse_url($decodedUrl);
        $scheme = strtolower((string)($parts['scheme'] ?? ''));
        $host = (string)($parts['host'] ?? '');
        if (!in_array($scheme, ['http', 'https'], true) || $host === '' || isPrivateOrLocalHost($host)) {
            http_response_code(403);
            exit;
        }

        $cacheDir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'cache';
        $cacheTtl = 7 * 24 * 60 * 60;
        if (!is_dir($cacheDir)) {
            @mkdir($cacheDir, 0775, true);
        }

        // Bersihkan file cache yang kadaluarsa.
        if (is_dir($cacheDir)) {
            $staleFiles = glob($cacheDir . DIRECTORY_SEPARATOR . '*');
            if (is_array($staleFiles)) {
                $staleBefore = time() - $cacheTtl;
                foreach ($staleFiles as $staleFile) {
                    if (is_file($staleFile) && @filemtime($staleFile) < $staleBefore) {
                        @unlink($staleFile);
                    }
                }
            }
        }

        $cacheKey = hash('sha256', $decodedUrl);
        $cachedCandidates = glob($cacheDir . DIRECTORY_SEPARATOR . $cacheKey . '.*') ?: [];
        foreach ($cachedCandidates as $cachedFile) {
            if (!is_file($cachedFile)) continue;
            if (@filemtime($cachedFile) < (time() - $cacheTtl)) {
                @unlink($cachedFile);
                continue;
            }

            $cachedMime = @mime_content_type($cachedFile);
            if (!is_string($cachedMime) || stripos($cachedMime, 'image/') !== 0) {
                $cachedMime = 'image/jpeg';
            }

            header('X-Proxy-Cache: HIT');
            header('Content-Type: ' . $cachedMime);
            readfile($cachedFile);
            exit;
        }

        $body = false;
        $contentType = '';

        if (function_exists('curl_init')) {
            $ch = curl_init($decodedUrl);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_CONNECTTIMEOUT => 8,
                CURLOPT_TIMEOUT => 20,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
                CURLOPT_HTTPHEADER => [
                    'Accept: image/*,*/*;q=0.8',
                    'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/123 Safari/537.36',
                    'Referer: https://myanimelist.net/'
                ],
            ]);
            $body = curl_exec($ch);
            $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $contentType = (string)curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
            curl_close($ch);

            if ($body === false || $status >= 400 || $status === 0) {
                http_response_code(502);
                exit;
            }
        } else {
            $context = stream_context_create([
                'http' => [
                    'method' => 'GET',
                    'timeout' => 20,
                    'header' => "Accept: image/*,*/*;q=0.8\r\nUser-Agent: AnimeWaifuVault/1.0\r\nReferer: https://myanimelist.net/"
                ]
            ]);
            $body = @file_get_contents($decodedUrl, false, $context);
            if ($body === false) {
                http_response_code(502);
                exit;
            }

            if (isset($http_response_header) && is_array($http_response_header)) {
                foreach ($http_response_header as $line) {
                    if (stripos($line, 'Content-Type:') === 0) {
                        $contentType = trim(substr($line, strlen('Content-Type:')));
                        break;
                    }
                }
            }
        }

        if (!is_string($body) || $body === '') {
            http_response_code(502);
            exit;
        }

        $normalizedType = strtolower(trim(explode(';', $contentType)[0] ?? ''));
        if ($normalizedType === '' || stripos($normalizedType, 'image/') !== 0) {
            $finfoMime = '';
            if (function_exists('finfo_open') && function_exists('finfo_buffer') && function_exists('finfo_close')) {
                $finfo = @finfo_open(FILEINFO_MIME_TYPE);
                if ($finfo) {
                    $finfoMime = @finfo_buffer($finfo, $body);
                    @finfo_close($finfo);
                }
            }
            if (is_string($finfoMime) && stripos($finfoMime, 'image/') === 0) {
                $normalizedType = strtolower(trim($finfoMime));
            } else {
                $normalizedType = 'image/jpeg';
            }
        }

        $mimeToExt = [
            'image/jpeg' => 'jpg',
            'image/jpg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
            'image/avif' => 'avif'
        ];
        $ext = $mimeToExt[$normalizedType] ?? 'jpg';
        $cacheFile = $cacheDir . DIRECTORY_SEPARATOR . $cacheKey . '.' . $ext;
        @file_put_contents($cacheFile, $body, LOCK_EX);

        header('X-Proxy-Cache: MISS');
        header('Content-Type: ' . $normalizedType);
        echo $body;
        exit;

    case 'session_status':
        header('Cache-Control: no-store, no-cache, must-revalidate');
        $db = getDB();
        $userId = getCurrentUserId();
        if (!$userId) {
            jsonResponse(['authenticated' => false]);
        }

        if (!isSessionPasswordVersionValid($db, $userId)) {
            invalidateSessionState();
            jsonResponse([
                'authenticated' => false,
                'reason' => 'password_changed',
                'message' => 'Password akun telah diganti di perangkat lain. Silakan login ulang.'
            ]);
        }

        $user = getUserById($db, $userId);
        if (!$user) {
            invalidateSessionState();
            jsonResponse(['authenticated' => false]);
        }

        $stmt = $db->prepare("SELECT COUNT(*) FROM user_credentials WHERE user_id = ?");
        $stmt->execute([$userId]);
        $hasBiometric = ((int)$stmt->fetchColumn()) > 0;

        jsonResponse([
            'authenticated' => true,
            'user' => $user,
            'has_biometric' => $hasBiometric
        ]);
        break;

    case 'signup':
        if ($method !== 'POST') {
            jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
        }

        $db = getDB();
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = (string)($_POST['password'] ?? '');

        if (mb_strlen($username) < 3) {
            jsonResponse(['success' => false, 'message' => 'Username minimal 3 karakter'], 400);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            jsonResponse(['success' => false, 'message' => 'Format email tidak valid'], 400);
        }
        if (strlen($password) < 8) {
            jsonResponse(['success' => false, 'message' => 'Password minimal 8 karakter'], 400);
        }

        $stmt = $db->prepare("SELECT id FROM users WHERE email = ? OR username = ? LIMIT 1");
        $stmt->execute([$email, $username]);
        if ($stmt->fetch()) {
            jsonResponse(['success' => false, 'message' => 'Email atau username sudah terpakai'], 400);
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $defaultPict = 'https://api.dicebear.com/7.x/adventurer/svg?seed=' . rawurlencode($username);

        $stmt = $db->prepare("INSERT INTO users (username, email, password_hash, profile_pict, bio) VALUES (?,?,?,?,?)");
        $stmt->execute([$username, $email, $passwordHash, $defaultPict, '']);

        $userId = (int)$db->lastInsertId();
        session_regenerate_id(true);
        attachSessionForUser($db, $userId);

        jsonResponse([
            'success' => true,
            'user' => getUserById($db, $userId),
            'has_biometric' => false
        ]);
        break;

    case 'login':
        if ($method !== 'POST') {
            jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
        }

        $db = getDB();
        $identifier = trim($_POST['identifier'] ?? '');
        $password = (string)($_POST['password'] ?? '');

        if ($identifier === '' || $password === '') {
            jsonResponse(['success' => false, 'message' => 'Email/username dan password wajib diisi'], 400);
        }

        $stmt = $db->prepare("SELECT * FROM users WHERE email = ? OR username = ? LIMIT 1");
        $stmt->execute([$identifier, $identifier]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, (string)$user['password_hash'])) {
            jsonResponse(['success' => false, 'message' => 'Login gagal. Cek kredensial.'], 401);
        }

        session_regenerate_id(true);
        attachSessionForUser($db, (int)$user['id']);

        $stmt = $db->prepare("SELECT COUNT(*) FROM user_credentials WHERE user_id = ?");
        $stmt->execute([(int)$user['id']]);

        jsonResponse([
            'success' => true,
            'user' => getUserById($db, (int)$user['id']),
            'has_biometric' => ((int)$stmt->fetchColumn()) > 0
        ]);
        break;

    case 'logout':
        invalidateSessionState();

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                (bool)$params['secure'],
                (bool)$params['httponly']
            );
        }

        session_destroy();
        jsonResponse(['success' => true]);
        break;

    case 'forgot_password':
        if ($method !== 'POST') {
            jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
        }

        $db = getDB();
        $email = trim($_POST['email'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            jsonResponse(['success' => true, 'message' => 'Jika email terdaftar, token reset telah dibuat.']);
        }

        $stmt = $db->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $userId = $stmt->fetchColumn();

        if (!$userId) {
            jsonResponse(['success' => true, 'message' => 'Jika email terdaftar, token reset telah dibuat.']);
        }

        // Keep only one active reset token per user to avoid confusion during testing.
        $db->prepare("UPDATE password_reset_tokens SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL")
            ->execute([(int)$userId]);

        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $token = '';
        for ($i = 0; $i < 8; $i++) {
            $token .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }
        // Use DB clock for expiry to avoid PHP/MySQL timezone mismatch on shared hosting/local stacks.
        $stmt = $db->prepare("INSERT INTO password_reset_tokens (user_id, token, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 30 MINUTE))");
        $stmt->execute([(int)$userId, $token]);

        jsonResponse([
            'success' => true,
            'message' => 'Token reset dibuat. (Demo: gunakan token ini di form reset)',
            'reset_token' => $token
        ]);
        break;

    case 'reset_password':
        if ($method !== 'POST') {
            jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
        }

        $db = getDB();
        $token = normalizeResetToken((string)($_POST['token'] ?? ''));
        $newPassword = (string)($_POST['new_password'] ?? '');

        if ($token === '' || strlen($newPassword) < 8) {
            jsonResponse(['success' => false, 'message' => 'Token dan password baru wajib valid'], 400);
        }

        $stmt = $db->prepare("SELECT * FROM password_reset_tokens WHERE UPPER(token) = ? AND used_at IS NULL AND expires_at > NOW() ORDER BY id DESC LIMIT 1");
        $stmt->execute([$token]);
        $reset = $stmt->fetch();

        if (!$reset) {
            jsonResponse(['success' => false, 'message' => 'Token reset tidak valid / kadaluarsa'], 400);
        }

        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $targetUserId = (int)$reset['user_id'];
        $db->prepare("UPDATE users SET password_hash = ?, password_changed_at = NOW() WHERE id = ?")
            ->execute([$passwordHash, $targetUserId]);
        $db->prepare("UPDATE password_reset_tokens SET used_at = NOW() WHERE id = ?")->execute([(int)$reset['id']]);
        bumpSyncVersion($db, $targetUserId, 'settings');

        jsonResponse(['success' => true, 'message' => 'Password berhasil direset']);
        break;

    case 'search_anime':
        $query = trim((string)($_GET['q'] ?? ''));
        if (mb_strlen($query) < 2) {
            jsonResponse(['success' => true, 'data' => []]);
        }

        $url = 'https://api.jikan.moe/v4/anime?q=' . rawurlencode($query) . '&limit=25';
        $result = fetchExternalJson($url);
        if (!$result['ok']) {
            $fallback = searchAnimeFallback($query);
            if ($fallback['ok']) {
                jsonResponse(['success' => true, 'data' => $fallback['data'] ?? []]);
            }

            $status = (int)($result['status'] ?? 502);
            $message = ($status === 429)
                ? 'API sedang limit. Coba lagi beberapa detik.'
                : (string)($result['message'] ?? 'Gagal mengambil data anime');
            jsonResponse(['success' => false, 'message' => $message], $status > 0 ? $status : 502);
        }

        $payload = $result['data'] ?? [];
        if (isJikanUnavailableMessage((array)($payload ?? []))) {
            $fallback = searchAnimeFallback($query);
            if ($fallback['ok']) {
                jsonResponse(['success' => true, 'data' => $fallback['data'] ?? []]);
            }
        }

        jsonResponse(['success' => true, 'data' => $payload['data'] ?? []]);
        break;

    case 'search_waifu':
        $query = trim((string)($_GET['q'] ?? ''));
        if (mb_strlen($query) < 2) {
            jsonResponse(['success' => true, 'data' => []]);
        }

        $url = 'https://api.jikan.moe/v4/characters?q=' . rawurlencode($query) . '&limit=25';
        $result = fetchExternalJson($url);
        if (!$result['ok']) {
            $fallback = searchWaifuFallback($query);
            if ($fallback['ok']) {
                jsonResponse(['success' => true, 'data' => $fallback['data'] ?? []]);
            }

            $status = (int)($result['status'] ?? 502);
            $message = ($status === 429)
                ? 'API sedang limit. Coba lagi beberapa detik.'
                : (string)($result['message'] ?? 'Gagal mengambil data waifu/karakter');
            jsonResponse(['success' => false, 'message' => $message], $status > 0 ? $status : 502);
        }

        $payload = $result['data'] ?? [];
        if (isJikanUnavailableMessage((array)($payload ?? []))) {
            $fallback = searchWaifuFallback($query);
            if ($fallback['ok']) {
                jsonResponse(['success' => true, 'data' => $fallback['data'] ?? []]);
            }
        }

        jsonResponse(['success' => true, 'data' => $payload['data'] ?? []]);
        break;

    case 'search_character_full':
        $charId = (int)($_GET['id'] ?? 0);
        if ($charId <= 0) {
            jsonResponse(['success' => false, 'message' => 'ID karakter tidak valid'], 400);
        }

        $charSource = strtolower(trim((string)($_GET['source'] ?? '')));
        if ($charSource === 'anilist') {
            $fallback = searchCharacterFullFallback($charId);
            if ($fallback['ok']) {
                jsonResponse(['success' => true, 'data' => $fallback['data'] ?? null]);
            }
            jsonResponse(['success' => false, 'message' => $fallback['message'] ?? 'Gagal mengambil detail karakter'], 502);
        }

        $url = 'https://api.jikan.moe/v4/characters/' . $charId . '/full';
        $result = fetchExternalJson($url);
        if (!$result['ok']) {
            $fallback = searchCharacterFullFallback($charId);
            if ($fallback['ok']) {
                jsonResponse(['success' => true, 'data' => $fallback['data'] ?? null]);
            }

            $status = (int)($result['status'] ?? 502);
            $message = ($status === 429)
                ? 'API sedang limit. Coba lagi beberapa detik.'
                : (string)($result['message'] ?? 'Gagal mengambil detail karakter');
            jsonResponse(['success' => false, 'message' => $message], $status > 0 ? $status : 502);
        }

        $payload = $result['data'] ?? [];
        if (isJikanUnavailableMessage((array)($payload ?? []))) {
            $fallback = searchCharacterFullFallback($charId);
            if ($fallback['ok']) {
                jsonResponse(['success' => true, 'data' => $fallback['data'] ?? null]);
            }
        }

        jsonResponse(['success' => true, 'data' => $payload['data'] ?? null]);
        break;

    case 'get_anime_characters':
        $animeId = (int)($_GET['anime_id'] ?? 0);
        $malId = (int)($_GET['mal_id'] ?? 0);
        $anilistId = (int)($_GET['anilist_id'] ?? 0);
        $title = trim((string)($_GET['title'] ?? ''));
        $imageHint = '';
        $epsHint = 0;

        $db = null;
        $authedUserId = null;
        $existingDbMalId = 0;

        if ($animeId > 0) {
            $db = getDB();
            $candidateUid = getCurrentUserId();
            if ($candidateUid && isSessionPasswordVersionValid($db, $candidateUid)) {
                $stmtAnimeRow = $db->prepare("SELECT id, mal_id, judul, gambar_path, eps_total FROM animes WHERE id = ? AND user_id = ? LIMIT 1");
                $stmtAnimeRow->execute([$animeId, $candidateUid]);
                $animeRow = $stmtAnimeRow->fetch();
                if ($animeRow) {
                    $authedUserId = $candidateUid;
                    $existingDbMalId = (int)($animeRow['mal_id'] ?? 0);
                    if ($malId <= 0 && $existingDbMalId > 0) {
                        $malId = $existingDbMalId;
                    }
                    if ($title === '' && !empty($animeRow['judul'])) {
                        $title = trim((string)$animeRow['judul']);
                    }
                    $imageHint = (string)($animeRow['gambar_path'] ?? '');
                    $epsHint = (int)($animeRow['eps_total'] ?? 0);
                }
            }
        }

        if ($malId <= 0 && $anilistId <= 0 && mb_strlen($title) < 1) {
            jsonResponse(['success' => false, 'message' => 'ID atau judul anime diperlukan'], 400);
        }

        $charResult = fetchAnimeCharactersCombined($malId, $anilistId, $title, $imageHint, $epsHint);
        if (!$charResult['ok']) {
            jsonResponse([
                'success' => false,
                'message' => (string)($charResult['message'] ?? 'Gagal mengambil daftar karakter anime')
            ], 502);
        }

        $resolvedMalId = (int)($charResult['mal_id'] ?? 0);
        if ($animeId > 0 && $authedUserId !== null && $db !== null && $resolvedMalId > 0 && $existingDbMalId <= 0) {
            $stmtBackfillMal = $db->prepare("UPDATE animes SET mal_id = ?, updated_at = updated_at WHERE id = ? AND user_id = ? AND (mal_id IS NULL OR mal_id = 0)");
            $stmtBackfillMal->execute([$resolvedMalId, $animeId, $authedUserId]);
        }

        $animeTitles = $charResult['anime_titles'] ?? [];
        if (!is_array($animeTitles)) $animeTitles = [];
        if ($title !== '' && !in_array($title, $animeTitles, true)) {
            array_unshift($animeTitles, $title);
        }

        jsonResponse([
            'success' => true,
            'mal_id' => $resolvedMalId > 0 ? $resolvedMalId : null,
            'anilist_id' => ((int)($charResult['anilist_id'] ?? 0)) > 0 ? (int)$charResult['anilist_id'] : null,
            'anime_titles' => array_values(array_unique($animeTitles)),
            'source' => (string)($charResult['source'] ?? 'jikan'),
            'data' => $charResult['data'] ?? []
        ]);
        break;

    case 'get_profile':
        $db = getDB();
        $userId = requireAuth($db);

        $user = getUserById($db, $userId);
        if (!$user) {
            jsonResponse(['success' => false, 'message' => 'User tidak ditemukan'], 404);
        }

        $stmt = $db->prepare("SELECT COUNT(*) FROM user_credentials WHERE user_id = ?");
        $stmt->execute([$userId]);
        $hasBiometric = ((int)$stmt->fetchColumn()) > 0;

        jsonResponse(['success' => true, 'user' => $user, 'has_biometric' => $hasBiometric]);
        break;

    case 'update_profile':
        if ($method !== 'POST') {
            jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
        }

        $db = getDB();
        $userId = requireAuth();

        $current = getUserById($db, $userId);
        if (!$current) jsonResponse(['success' => false, 'message' => 'User tidak ditemukan'], 404);

        $username = trim($_POST['username'] ?? (string)$current['username']);
        $bio = trim($_POST['bio'] ?? (string)$current['bio']);
        $profilePict = $current['profile_pict'] ?? null;

        if (mb_strlen($username) < 3) {
            jsonResponse(['success' => false, 'message' => 'Username minimal 3 karakter'], 400);
        }

        $usernameCheck = $db->prepare("SELECT id FROM users WHERE username = ? AND id <> ? LIMIT 1");
        $usernameCheck->execute([$username, $userId]);
        if ($usernameCheck->fetch()) {
            jsonResponse(['success' => false, 'message' => 'Username sudah dipakai user lain'], 400);
        }

        if (!empty($_FILES['profile_pict']['name'])) {
            $uploaded = uploadFile($_FILES['profile_pict'], 'profile');
            if (!$uploaded) {
                jsonResponse(['success' => false, 'message' => 'Gagal upload foto profil'], 400);
            }
            $profilePict = $uploaded;
        } elseif (!empty($_POST['profile_pict_data_url']) && str_starts_with($_POST['profile_pict_data_url'], 'data:image/')) {
            $payload = $_POST['profile_pict_data_url'];
            $parts = explode(',', $payload, 2);
            if (count($parts) === 2) {
                $bin = base64_decode($parts[1], true);
                if ($bin !== false) {
                    $filename = uniqid('profile_', true) . '.png';
                    $dir = UPLOAD_DIR . 'profile/';
                    if (!is_dir($dir)) mkdir($dir, 0755, true);
                    file_put_contents($dir . $filename, $bin);
                    $profilePict = UPLOAD_URL . 'profile/' . $filename;
                }
            }
        }

        $stmt = $db->prepare("UPDATE users SET username = ?, bio = ?, profile_pict = ? WHERE id = ?");
        $stmt->execute([$username, $bio, $profilePict, $userId]);
        bumpSyncVersion($db, $userId, 'settings');

        jsonResponse(['success' => true, 'user' => getUserById($db, $userId)]);
        break;

    case 'change_password':
        if ($method !== 'POST') {
            jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
        }

        $db = getDB();
        $userId = requireAuth();
        $currentPassword = (string)($_POST['current_password'] ?? '');
        $newPassword = (string)($_POST['new_password'] ?? '');

        if (strlen($newPassword) < 8) {
            jsonResponse(['success' => false, 'message' => 'Password baru minimal 8 karakter'], 400);
        }

        $stmt = $db->prepare("SELECT password_hash FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([$userId]);
        $storedHash = $stmt->fetchColumn();

        if (!$storedHash || !password_verify($currentPassword, (string)$storedHash)) {
            jsonResponse(['success' => false, 'message' => 'Password lama salah'], 400);
        }

        $db->prepare("UPDATE users SET password_hash = ?, password_changed_at = NOW() WHERE id = ?")
            ->execute([password_hash($newPassword, PASSWORD_DEFAULT), $userId]);
        bumpSyncVersion($db, $userId, 'settings');
        $_SESSION['password_version'] = getPasswordVersion($db, $userId);

        jsonResponse(['success' => true, 'message' => 'Password berhasil diganti']);
        break;

    case 'webauthn_begin_register':
        $db = getDB();
        $userId = requireAuth();
        $user = getUserById($db, $userId);
        if (!$user) jsonResponse(['success' => false, 'message' => 'User tidak ditemukan'], 404);

        $challenge = randomChallenge();
        $_SESSION['webauthn_register_challenge'] = $challenge;

        jsonResponse([
            'success' => true,
            'challenge' => $challenge,
            'user' => [
                'id' => (string)$userId,
                'name' => $user['email'],
                'displayName' => $user['username']
            ],
            'rp' => [
                'name' => 'Anime & Waifu Vault',
                'id' => getWebAuthnRpId()
            ]
        ]);
        break;

    case 'webauthn_finish_register':
        if ($method !== 'POST') {
            jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
        }

        $db = getDB();
        $userId = requireAuth();
        $body = getJsonBody();

        $challenge = $body['challenge'] ?? '';
        $credentialId = normalizeCredentialId((string)($body['credentialId'] ?? ''));
        $publicKey = (string)($body['publicKey'] ?? '');
        $signCount = (int)($body['signCount'] ?? 0);
        $transports = isset($body['transports']) && is_array($body['transports']) ? implode(',', $body['transports']) : null;

        if ($challenge === '' || $credentialId === '') {
            jsonResponse(['success' => false, 'message' => 'Payload WebAuthn tidak lengkap'], 400);
        }
        if (!isset($_SESSION['webauthn_register_challenge']) || $_SESSION['webauthn_register_challenge'] !== $challenge) {
            jsonResponse(['success' => false, 'message' => 'Challenge register tidak valid'], 400);
        }

        $stmt = $db->prepare("INSERT INTO user_credentials (user_id, credential_id, public_key, sign_count, transports) VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE user_id = VALUES(user_id), public_key = VALUES(public_key), sign_count = VALUES(sign_count), transports = VALUES(transports)");
        $stmt->execute([$userId, $credentialId, $publicKey, $signCount, $transports]);

        unset($_SESSION['webauthn_register_challenge']);
        jsonResponse(['success' => true, 'message' => 'Biometrik berhasil diaktifkan']);
        break;

    case 'webauthn_begin_login':
        $db = getDB();
        $email = strtolower(trim((string)($_GET['email'] ?? '')));
        $challenge = randomChallenge();
        $_SESSION['webauthn_login_challenge'] = $challenge;

        $allowCredentials = [];
        if ($email !== '') {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                jsonResponse(['success' => false, 'message' => 'Isi email valid untuk login biometrik.'], 400);
            }

            $stmt = $db->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);
            $targetUserId = (int)$stmt->fetchColumn();
            if (!$targetUserId) {
                jsonResponse(['success' => false, 'message' => 'Email tidak ditemukan.'], 404);
            }

            $stmt = $db->prepare("SELECT credential_id FROM user_credentials WHERE user_id = ?");
            $stmt->execute([$targetUserId]);
            $credentialRows = $stmt->fetchAll();
            if (!$credentialRows) {
                jsonResponse(['success' => false, 'message' => 'Biometrik belum diaktifkan untuk email ini.'], 400);
            }

            foreach ($credentialRows as $row) {
                $id = normalizeCredentialId((string)($row['credential_id'] ?? ''));
                if ($id !== '') {
                    $allowCredentials[] = ['type' => 'public-key', 'id' => $id];
                }
            }

            if (!$allowCredentials) {
                jsonResponse(['success' => false, 'message' => 'Kredensial biometrik tidak ditemukan untuk email ini.'], 400);
            }

            $_SESSION['webauthn_login_expected_user_id'] = $targetUserId;
        } else {
            unset($_SESSION['webauthn_login_expected_user_id']);
        }

        jsonResponse([
            'success' => true,
            'challenge' => $challenge,
            'rpId' => getWebAuthnRpId(),
            'allow_credentials' => $allowCredentials
        ]);
        break;

    case 'webauthn_finish_login':
        if ($method !== 'POST') {
            jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
        }

        $db = getDB();
        $body = getJsonBody();
        $challenge = $body['challenge'] ?? '';
        $credentialId = normalizeCredentialId((string)($body['credentialId'] ?? ''));

        if ($challenge === '' || $credentialId === '') {
            jsonResponse(['success' => false, 'message' => 'Payload WebAuthn tidak lengkap'], 400);
        }
        if (!isset($_SESSION['webauthn_login_challenge']) || $_SESSION['webauthn_login_challenge'] !== $challenge) {
            jsonResponse(['success' => false, 'message' => 'Challenge login tidak valid'], 400);
        }

        $stmt = $db->prepare("SELECT user_id FROM user_credentials WHERE credential_id = ? LIMIT 1");
        $stmt->execute([$credentialId]);
        $userId = (int)$stmt->fetchColumn();

        $expectedUserId = isset($_SESSION['webauthn_login_expected_user_id']) ? (int)$_SESSION['webauthn_login_expected_user_id'] : 0;
        if ($expectedUserId > 0 && $userId > 0 && $userId !== $expectedUserId) {
            unset($_SESSION['webauthn_login_challenge'], $_SESSION['webauthn_login_expected_user_id']);
            jsonResponse(['success' => false, 'message' => 'Kredensial biometrik tidak cocok dengan email yang diisi.'], 401);
        }

        if (!$userId) {
            jsonResponse(['success' => false, 'message' => 'Kredensial biometrik tidak terdaftar'], 401);
        }

        $db->prepare("UPDATE user_credentials SET last_used_at = NOW() WHERE credential_id = ?")
            ->execute([$credentialId]);

        session_regenerate_id(true);
        attachSessionForUser($db, $userId);
        unset($_SESSION['webauthn_login_challenge'], $_SESSION['webauthn_login_expected_user_id']);

         jsonResponse([
            'success' => true,
            'user' => getUserById($db, $userId),
            'has_biometric' => true
        ]);
        break;

    case 'get_fav_modes':
        $db = getDB();
        $userId = requireAuth();
        $waifuMode = getSetting($db, userSettingKey($userId, 'fav_mode_waifu'), 'auto');
        $animeMode = getSetting($db, userSettingKey($userId, 'fav_mode_anime'), 'auto');
        jsonResponse([
            'success' => true,
            'modes' => [
                'waifu' => ($waifuMode === 'manual' ? 'manual' : 'auto'),
                'anime' => ($animeMode === 'manual' ? 'manual' : 'auto')
            ]
        ]);
        break;

    case 'set_fav_mode':
        $db = getDB();
        $userId = requireAuth();
        $type = ($_GET['type'] ?? '') === 'anime' ? 'anime' : 'waifu';
        $mode = ($_GET['mode'] ?? '') === 'manual' ? 'manual' : 'auto';
        setSetting($db, userSettingKey($userId, 'fav_mode_' . $type), $mode);
        bumpSyncVersion($db, $userId, 'settings');
        jsonResponse(['success' => true]);
        break;

    case 'get_sync_status':
        $db = getDB();
        $userId = requireAuth();
        ensureAppSettingsTable($db);

        jsonResponse([
            'last_anime' => getSyncVersion($db, $userId, 'anime'),
            'last_waifu' => getSyncVersion($db, $userId, 'waifu'),
            'last_settings' => getSyncVersion($db, $userId, 'settings')
        ]);
        break;

    case 'get_vault_sync_state':
        $db = getDB();
        $userId = requireAuth($db);
        ensureAppSettingsTable($db);
        $raw = getSetting($db, userSettingKey($userId, 'vault_sync_state'), '');
        $decoded = $raw !== '' ? json_decode($raw, true) : null;
        if (!is_array($decoded)) $decoded = [];

        $syncedIds = array_values(array_unique(array_filter(
            array_map('intval', is_array($decoded['synced_ids'] ?? null) ? $decoded['synced_ids'] : []),
            static fn($n) => $n > 0
        )));
        $failedRaw = is_array($decoded['failed_items'] ?? null) ? array_slice($decoded['failed_items'], 0, 100) : [];
        $failedItems = [];
        foreach ($failedRaw as $fi) {
            if (!is_array($fi)) continue;
            $failedItems[] = [
                'id' => (int)($fi['id'] ?? 0),
                'title' => mb_substr(trim((string)($fi['title'] ?? '')), 0, 160),
                'reason' => mb_substr(trim((string)($fi['reason'] ?? '')), 0, 200)
            ];
        }

        jsonResponse([
            'success' => true,
            'state' => [
                'synced_ids' => $syncedIds,
                'failed_items' => $failedItems,
                'last_run_at' => (string)($decoded['last_run_at'] ?? ''),
                'last_mode' => (string)($decoded['last_mode'] ?? ''),
                'last_summary' => (string)($decoded['last_summary'] ?? ''),
                'is_running' => !empty($decoded['is_running']),
                'active_run_id' => (string)($decoded['active_run_id'] ?? ''),
                'progress_done' => (int)($decoded['progress_done'] ?? 0),
                'progress_total' => (int)($decoded['progress_total'] ?? 0),
                'progress_title' => (string)($decoded['progress_title'] ?? ''),
                'progress_eta' => (string)($decoded['progress_eta'] ?? ''),
                'updated_at' => (string)($decoded['updated_at'] ?? '')
            ]
        ]);
        break;

    case 'save_vault_sync_state':
        $db = getDB();
        $userId = requireAuth($db);
        ensureAppSettingsTable($db);
        $rawBody = file_get_contents('php://input');
        $payload = json_decode($rawBody ?: '{}', true);
        if (!is_array($payload)) $payload = [];

        $existingRaw = getSetting($db, userSettingKey($userId, 'vault_sync_state'), '');
        $existing = $existingRaw !== '' ? json_decode($existingRaw, true) : null;
        if (!is_array($existing)) $existing = [];

        $syncedIds = array_key_exists('synced_ids', $payload) && is_array($payload['synced_ids'])
            ? $payload['synced_ids']
            : (is_array($existing['synced_ids'] ?? null) ? $existing['synced_ids'] : []);
        $syncedIds = array_values(array_unique(array_filter(
            array_map('intval', $syncedIds),
            static fn($n) => $n > 0
        )));

        $failedInput = array_key_exists('failed_items', $payload) && is_array($payload['failed_items'])
            ? $payload['failed_items']
            : (is_array($existing['failed_items'] ?? null) ? $existing['failed_items'] : []);
        $failedItems = [];
        foreach (array_slice($failedInput, 0, 100) as $fi) {
            if (!is_array($fi)) continue;
            $t = mb_substr(trim((string)($fi['title'] ?? '')), 0, 160);
            if ($t === '') continue;
            $failedItems[] = [
                'id' => (int)($fi['id'] ?? 0),
                'title' => $t,
                'reason' => mb_substr(trim((string)($fi['reason'] ?? '')), 0, 200)
            ];
        }

        $cleanState = [
            'synced_ids' => $syncedIds,
            'failed_items' => $failedItems,
            'last_run_at' => array_key_exists('last_run_at', $payload)
                ? mb_substr(trim((string)$payload['last_run_at']), 0, 60)
                : (string)($existing['last_run_at'] ?? ''),
            'last_mode' => array_key_exists('last_mode', $payload)
                ? mb_substr(trim((string)$payload['last_mode']), 0, 30)
                : (string)($existing['last_mode'] ?? ''),
            'last_summary' => array_key_exists('last_summary', $payload)
                ? mb_substr(trim((string)$payload['last_summary']), 0, 240)
                : (string)($existing['last_summary'] ?? ''),
            'is_running' => array_key_exists('is_running', $payload)
                ? (bool)$payload['is_running']
                : !empty($existing['is_running']),
            'active_run_id' => array_key_exists('active_run_id', $payload)
                ? mb_substr(trim((string)$payload['active_run_id']), 0, 64)
                : (string)($existing['active_run_id'] ?? ''),
            'progress_done' => array_key_exists('progress_done', $payload)
                ? max(0, (int)$payload['progress_done'])
                : (int)($existing['progress_done'] ?? 0),
            'progress_total' => array_key_exists('progress_total', $payload)
                ? max(0, (int)$payload['progress_total'])
                : (int)($existing['progress_total'] ?? 0),
            'progress_title' => array_key_exists('progress_title', $payload)
                ? mb_substr(trim((string)$payload['progress_title']), 0, 160)
                : (string)($existing['progress_title'] ?? ''),
            'progress_eta' => array_key_exists('progress_eta', $payload)
                ? mb_substr(trim((string)$payload['progress_eta']), 0, 80)
                : (string)($existing['progress_eta'] ?? ''),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        setSetting($db, userSettingKey($userId, 'vault_sync_state'), json_encode($cleanState, JSON_UNESCAPED_UNICODE));
        if (!empty($payload['bump_settings'])) {
            bumpSyncVersion($db, $userId, 'settings');
        }
        jsonResponse(['success' => true, 'state' => $cleanState]);
        break;

    case 'get_animes':
        $db = getDB();
        $userId = requireAuth();
        $status = $_GET['status'] ?? '';
        $hasSortOrder = hasColumn($db, 'animes', 'sort_order');
        $hasUpdatedAt = hasColumn($db, 'animes', 'updated_at');
        $sql = "SELECT * FROM animes WHERE user_id = ?";
        $params = [$userId];
        if ($status) {
            $sql .= " AND status = ?";
            $params[] = $status;
        }
        $orderParts = ["is_fav DESC"];
        if ($hasSortOrder) {
            $orderParts[] = "sort_order ASC";
        }
        if ($hasUpdatedAt) {
            $orderParts[] = "updated_at DESC";
        } else {
            $orderParts[] = "id DESC";
        }
        $sql .= " ORDER BY " . implode(', ', $orderParts);
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        jsonResponse(['data' => $stmt->fetchAll()]);
        break;

    case 'get_anime_details':
        $db = getDB();
        $userId = requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $db->prepare("SELECT * FROM animes WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $userId]);
        jsonResponse($stmt->fetch());
        break;

    case 'add_anime':
        $db = getDB();
        $userId = requireAuth();

        $stmtCheck = $db->prepare("SELECT id FROM animes WHERE judul = ? AND user_id = ? LIMIT 1");
        $stmtCheck->execute([$_POST['judul'], $userId]);
        if ($stmtCheck->fetch()) {
            jsonResponse(['success' => false, 'message' => 'Judul anime ini sudah ada di koleksimu!'], 400);
        }

        $gambar_path = null;
        if (!empty($_FILES['gambar']['name'])) {
            $gambar_path = uploadFile($_FILES['gambar'], 'anime');
        } elseif (!empty($_POST['gambar_url'])) {
            $gambar_path = $_POST['gambar_url'];
        }

        $stmt = $db->prepare("INSERT INTO animes (user_id, mal_id, judul, eps_nonton, eps_total, genres, gambar_path, status) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->execute([
            $userId,
            $_POST['mal_id'] ?: null,
            $_POST['judul'],
            (int)$_POST['eps_nonton'],
            (int)$_POST['eps_total'],
            $_POST['genres'] ?? null,
            $gambar_path,
            $_POST['status'] ?? 'plan_to_watch'
        ]);

        bumpSyncVersion($db, $userId, 'anime');
        jsonResponse(['success' => true, 'id' => $db->lastInsertId()]);
        break;

    case 'update_anime':
        $db = getDB();
        $userId = requireAuth();
        $id = (int)$_POST['id'];
        $gambar_path = $_POST['gambar_existing'] ?? null;
        if (!empty($_FILES['gambar']['name'])) {
            $gambar_path = uploadFile($_FILES['gambar'], 'anime');
        } elseif (!empty($_POST['gambar_url'])) {
            $gambar_path = $_POST['gambar_url'];
        }

        $postedMalId = (int)($_POST['mal_id'] ?? 0);
        $stmt = $db->prepare("UPDATE animes SET mal_id=COALESCE(?, mal_id), judul=?, eps_nonton=?, eps_total=?, genres=?, gambar_path=?, status=? WHERE id=? AND user_id=?");
        $stmt->execute([
            $postedMalId > 0 ? $postedMalId : null,
            $_POST['judul'],
            (int)$_POST['eps_nonton'],
            (int)$_POST['eps_total'],
            $_POST['genres'] ?? null,
            $gambar_path,
            $_POST['status'],
            $id,
            $userId
        ]);
        bumpSyncVersion($db, $userId, 'anime');
        jsonResponse(['success' => true]);
        break;

    case 'delete_anime':
        $db = getDB();
        $userId = requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        $stmtAnime = $db->prepare("SELECT gambar_path FROM animes WHERE id = ? AND user_id = ? LIMIT 1");
        $stmtAnime->execute([$id, $userId]);
        $gambarPath = $stmtAnime->fetchColumn();

        $stmtDelete = $db->prepare("DELETE FROM animes WHERE id=? AND user_id=?");
        $stmtDelete->execute([$id, $userId]);

        if ($stmtDelete->rowCount() > 0) {
            deleteLocalUploadFile(is_string($gambarPath) ? $gambarPath : null);
        }

        bumpSyncVersion($db, $userId, 'anime');
        jsonResponse(['success' => true]);
        break;

    case 'toggle_anime_fav':
        $db = getDB();
        $userId = requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        $hasFavMarkedAt = hasColumn($db, 'animes', 'fav_marked_at');
        $hasSortOrder = hasColumn($db, 'animes', 'sort_order');

        $stmt = $db->prepare("SELECT is_fav FROM animes WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $userId]);
        $current = $stmt->fetchColumn();
        $new_val = $current ? 0 : 1;

        if ($hasFavMarkedAt) {
            if ($hasSortOrder && $new_val == 1) {
                $db->prepare("UPDATE animes SET is_fav = ?, fav_marked_at = CURRENT_TIMESTAMP, sort_order = (SELECT COALESCE(MAX(sort_order), 0) + 1 FROM (SELECT sort_order FROM animes WHERE user_id = ?) t), updated_at = updated_at WHERE id = ? AND user_id = ?")
                   ->execute([$new_val, $userId, $id, $userId]);
            } else {
                $db->prepare("UPDATE animes SET is_fav = ?, fav_marked_at = CASE WHEN ? = 1 THEN CURRENT_TIMESTAMP ELSE NULL END, updated_at = updated_at WHERE id = ? AND user_id = ?")
                   ->execute([$new_val, $new_val, $id, $userId]);
            }
        } else {
            if ($hasSortOrder && $new_val == 1) {
                $db->prepare("UPDATE animes SET is_fav = ?, sort_order = (SELECT COALESCE(MAX(sort_order), 0) + 1 FROM (SELECT sort_order FROM animes WHERE user_id = ?) t) WHERE id = ? AND user_id = ?")
                   ->execute([$new_val, $userId, $id, $userId]);
            } else {
                $db->prepare("UPDATE animes SET is_fav = ? WHERE id = ? AND user_id = ?")
                   ->execute([$new_val, $id, $userId]);
            }
        }
        bumpSyncVersion($db, $userId, 'anime');
        jsonResponse(['success' => true]);
        break;

    case 'get_waifus':
        $db = getDB();
        $userId = requireAuth();
        $hasSortOrder = hasColumn($db, 'waifus', 'sort_order');
        $hasUpdatedAt = hasColumn($db, 'waifus', 'updated_at');
        $orderParts = ["is_fav DESC"];
        if ($hasSortOrder) {
            $orderParts[] = "sort_order ASC";
        }
        if ($hasUpdatedAt) {
            $orderParts[] = "updated_at DESC";
        } else {
            $orderParts[] = "id DESC";
        }
        $stmt = $db->prepare("SELECT * FROM waifus WHERE user_id = ? ORDER BY " . implode(', ', $orderParts));
        $stmt->execute([$userId]);
        jsonResponse(['data' => $stmt->fetchAll()]);
        break;

    case 'get_waifu_details':
        $db = getDB();
        $userId = requireAuth();
        ensureWaifuGalleryTable($db);
        $id = (int)($_GET['id'] ?? 0);
        $waifu = $db->prepare("SELECT * FROM waifus WHERE id = ? AND user_id = ?");
        $waifu->execute([$id, $userId]);
        $data = $waifu->fetch();

        if (!$data) {
            jsonResponse(null);
        }

        $gallery = $db->prepare("SELECT * FROM waifu_gallery WHERE waifu_id = ? ORDER BY id DESC");
        $gallery->execute([$id]);
        $data['gallery'] = $gallery->fetchAll();
        jsonResponse($data);
        break;

    case 'add_waifu':
        $db = getDB();
        $userId = requireAuth();
        ensureWaifuGalleryTable($db);
        $hasFavMarkedAt = hasColumn($db, 'waifus', 'fav_marked_at');

        $stmtCheck = $db->prepare("SELECT id FROM waifus WHERE nama = ? AND user_id = ? LIMIT 1");
        $stmtCheck->execute([$_POST['nama'], $userId]);
        if ($stmtCheck->fetch()) {
            jsonResponse(['success' => false, 'message' => 'Nama waifu ini sudah ada di list!'], 400);
        }

        $pict_path = !empty($_FILES['pict']['name']) ? uploadFile($_FILES['pict'], 'waifu') : null;
        $official_url = $_POST['pict_existing'] ?? null;

        $isFav = isset($_POST['is_fav']) ? 1 : 0;
        if ($hasFavMarkedAt) {
            $stmt = $db->prepare("INSERT INTO waifus (user_id, nama, anime_asal, umur, bio, official_pict_url, is_fav, fav_marked_at, pict_path) VALUES (?,?,?,?,?,?,?,?,?)");
            $stmt->execute([
                $userId,
                $_POST['nama'],
                $_POST['anime_asal'],
                $_POST['umur'],
                $_POST['bio'],
                $official_url,
                $isFav,
                $isFav ? date('Y-m-d H:i:s') : null,
                $pict_path
            ]);
        } else {
            $stmt = $db->prepare("INSERT INTO waifus (user_id, nama, anime_asal, umur, bio, official_pict_url, is_fav, pict_path) VALUES (?,?,?,?,?,?,?,?)");
            $stmt->execute([
                $userId,
                $_POST['nama'],
                $_POST['anime_asal'],
                $_POST['umur'],
                $_POST['bio'],
                $official_url,
                $isFav,
                $pict_path
            ]);
        }

        $new_id = $db->lastInsertId();

        if ($official_url) {
            $db->prepare("INSERT INTO waifu_gallery (waifu_id, image_path) VALUES (?,?)")->execute([$new_id, $official_url]);
        }

        bumpSyncVersion($db, $userId, 'waifu');

        jsonResponse(['success' => true]);
        break;

    case 'delete_waifu':
        $db = getDB();
        $userId = requireAuth();
        ensureWaifuGalleryTable($db);
        $id = (int)($_GET['id'] ?? 0);

        $stmtWaifu = $db->prepare("SELECT pict_path FROM waifus WHERE id = ? AND user_id = ? LIMIT 1");
        $stmtWaifu->execute([$id, $userId]);
        $waifuPictPath = $stmtWaifu->fetchColumn();

        $stmtGallery = $db->prepare("SELECT g.image_path FROM waifu_gallery g JOIN waifus w ON w.id = g.waifu_id WHERE g.waifu_id = ? AND w.user_id = ?");
        $stmtGallery->execute([$id, $userId]);
        $galleryPaths = $stmtGallery->fetchAll(PDO::FETCH_COLUMN);

        $stmtDelete = $db->prepare("DELETE FROM waifus WHERE id=? AND user_id=?");
        $stmtDelete->execute([$id, $userId]);

        if ($stmtDelete->rowCount() > 0) {
            deleteLocalUploadFile(is_string($waifuPictPath) ? $waifuPictPath : null);
            foreach ($galleryPaths as $galleryPath) {
                deleteLocalUploadFile(is_string($galleryPath) ? $galleryPath : null);
            }
        }

        bumpSyncVersion($db, $userId, 'waifu');
        jsonResponse(['success' => true]);
        break;

    case 'update_waifu':
        $db = getDB();
        $userId = requireAuth();
        $id = (int)$_POST['id'];
        $hasFavMarkedAt = hasColumn($db, 'waifus', 'fav_marked_at');
        $pict_path = $_POST['pict_existing'] ?? null;
        if (!empty($_FILES['pict']['name'])) $pict_path = uploadFile($_FILES['pict'], 'waifu');
        $isFav = isset($_POST['is_fav']) ? 1 : 0;

        if ($hasFavMarkedAt) {
            $stmt = $db->prepare("UPDATE waifus SET nama=?, anime_asal=?, umur=?, bio=?, is_fav=?, fav_marked_at = CASE WHEN ? = 1 THEN COALESCE(fav_marked_at, CURRENT_TIMESTAMP) ELSE NULL END, pict_path=? WHERE id=? AND user_id=?");
            $stmt->execute([$_POST['nama'], $_POST['anime_asal'], $_POST['umur'], $_POST['bio'], $isFav, $isFav, $pict_path, $id, $userId]);
        } else {
            $stmt = $db->prepare("UPDATE waifus SET nama=?, anime_asal=?, umur=?, bio=?, is_fav=?, pict_path=? WHERE id=? AND user_id=?");
            $stmt->execute([$_POST['nama'], $_POST['anime_asal'], $_POST['umur'], $_POST['bio'], $isFav, $pict_path, $id, $userId]);
        }
        bumpSyncVersion($db, $userId, 'waifu');
        jsonResponse(['success' => true]);
        break;

    case 'add_gallery_item':
        $db = getDB();
        $userId = requireAuth();
        ensureWaifuGalleryTable($db);

        $waifuId = (int)($_POST['waifu_id'] ?? 0);
        $ownStmt = $db->prepare("SELECT id FROM waifus WHERE id = ? AND user_id = ? LIMIT 1");
        $ownStmt->execute([$waifuId, $userId]);
        if (!$ownStmt->fetch()) {
            jsonResponse(['success' => false, 'message' => 'Waifu tidak ditemukan'], 404);
        }

        $path = !empty($_FILES['art']['name']) ? uploadFile($_FILES['art'], 'fanart') : null;
        if ($path) {
            $db->prepare("INSERT INTO waifu_gallery (waifu_id, image_path) VALUES (?,?)")->execute([$waifuId, $path]);
        }
        bumpSyncVersion($db, $userId, 'waifu');
        jsonResponse(['success' => true]);
        break;

    case 'delete_gallery_item':
        $db = getDB();
        $userId = requireAuth();
        ensureWaifuGalleryTable($db);

        $galleryId = (int)($_GET['id'] ?? 0);
        $stmt = $db->prepare("SELECT g.id, g.image_path FROM waifu_gallery g JOIN waifus w ON w.id = g.waifu_id WHERE g.id = ? AND w.user_id = ? LIMIT 1");
        $stmt->execute([$galleryId, $userId]);
        $gallery = $stmt->fetch();
        if (!$gallery) {
            jsonResponse(['success' => false, 'message' => 'Item galeri tidak ditemukan'], 404);
        }

        $db->prepare("DELETE FROM waifu_gallery WHERE id = ?")->execute([$galleryId]);
        deleteLocalUploadFile($gallery['image_path'] ?? null);
        bumpSyncVersion($db, $userId, 'waifu');
        jsonResponse(['success' => true]);
        break;

    case 'toggle_fav':
        $db = getDB();
        $userId = requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        $hasFavMarkedAt = hasColumn($db, 'waifus', 'fav_marked_at');
        $hasSortOrder = hasColumn($db, 'waifus', 'sort_order');

        $stmt = $db->prepare("SELECT is_fav FROM waifus WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $userId]);
        $current = $stmt->fetchColumn();
        $new_val = $current ? 0 : 1;

        if ($hasFavMarkedAt) {
            if ($hasSortOrder && $new_val == 1) {
                $db->prepare("UPDATE waifus SET is_fav = ?, fav_marked_at = CURRENT_TIMESTAMP, sort_order = (SELECT COALESCE(MAX(sort_order), 0) + 1 FROM (SELECT sort_order FROM waifus WHERE user_id = ?) t), updated_at = updated_at WHERE id = ? AND user_id = ?")
                   ->execute([$new_val, $userId, $id, $userId]);
            } else {
                $db->prepare("UPDATE waifus SET is_fav = ?, fav_marked_at = CASE WHEN ? = 1 THEN CURRENT_TIMESTAMP ELSE NULL END, updated_at = updated_at WHERE id = ? AND user_id = ?")
                   ->execute([$new_val, $new_val, $id, $userId]);
            }
        } else {
            if ($hasSortOrder && $new_val == 1) {
                $db->prepare("UPDATE waifus SET is_fav = ?, sort_order = (SELECT COALESCE(MAX(sort_order), 0) + 1 FROM (SELECT sort_order FROM waifus WHERE user_id = ?) t), updated_at = updated_at WHERE id = ? AND user_id = ?")
                   ->execute([$new_val, $userId, $id, $userId]);
            } else {
                $db->prepare("UPDATE waifus SET is_fav = ?, updated_at = updated_at WHERE id = ? AND user_id = ?")
                   ->execute([$new_val, $id, $userId]);
            }
        }
        bumpSyncVersion($db, $userId, 'waifu');
        jsonResponse(['success' => true]);
        break;

    case 'update_fav_order':
        $db = getDB();
        $userId = requireAuth();

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (isset($data['type']) && isset($data['ids']) && is_array($data['ids'])) {
            $type = $data['type'];
            $ids = $data['ids'];
            $table = ($type === 'anime') ? 'animes' : 'waifus';

            foreach ($ids as $index => $id) {
                $orderValue = $index + 1;
                $stmt = $db->prepare("UPDATE $table SET sort_order = ? WHERE id = ? AND user_id = ?");
                $stmt->execute([$orderValue, (int)$id, $userId]);
            }

            bumpSyncVersion($db, $userId, $type === 'anime' ? 'anime' : 'waifu');
            jsonResponse(['success' => true]);
        } else {
            jsonResponse(['success' => false, 'message' => 'Data tidak lengkap']);
        }
        break;

    case 'get_auth_artwork':
        $assetsDir = __DIR__ . '/assets/';
        $foundUrl = 'assets/auth-hero.jpg';
        $isDefault = true;
        foreach (['webp', 'jpg', 'jpeg', 'png'] as $ext) {
            $candidate = $assetsDir . 'auth-hero-custom.' . $ext;
            if (is_file($candidate)) {
                $foundUrl = 'assets/auth-hero-custom.' . $ext . '?v=' . filemtime($candidate);
                $isDefault = false;
                break;
            }
        }
        jsonResponse(['success' => true, 'url' => $foundUrl, 'is_default' => $isDefault]);
        break;

    case 'upload_auth_artwork':
        $authUserId = (int)($_SESSION['user_id'] ?? 0);
        if ($authUserId <= 0) {
            jsonResponse(['success' => false, 'message' => 'Unauthorized'], 401);
        }
        $dataUrl = trim((string)($_POST['image_data'] ?? ''));
        if (!preg_match('#^data:image/(webp|jpeg|jpg|png);base64,(.+)$#i', $dataUrl, $m)) {
            jsonResponse(['success' => false, 'message' => 'Format gambar tidak valid'], 400);
        }
        $ext = strtolower($m[1]) === 'jpeg' ? 'jpg' : strtolower($m[1]);
        $bin = base64_decode($m[2], true);
        if ($bin === false || strlen($bin) > 4 * 1024 * 1024) {
            jsonResponse(['success' => false, 'message' => 'Ukuran gambar terlalu besar (maks 4MB)'], 400);
        }
        $assetsDir = __DIR__ . '/assets/';
        if (!is_dir($assetsDir)) {
            mkdir($assetsDir, 0755, true);
        }
        foreach (['webp', 'jpg', 'jpeg', 'png'] as $oldExt) {
            $oldFile = $assetsDir . 'auth-hero-custom.' . $oldExt;
            if (is_file($oldFile)) @unlink($oldFile);
        }
        $targetFile = $assetsDir . 'auth-hero-custom.' . $ext;
        if (file_put_contents($targetFile, $bin) === false) {
            jsonResponse(['success' => false, 'message' => 'Gagal menyimpan gambar ke folder assets'], 500);
        }
        jsonResponse(['success' => true, 'url' => 'assets/auth-hero-custom.' . $ext . '?v=' . time()]);
        break;

    case 'reset_auth_artwork':
        $authUserId = (int)($_SESSION['user_id'] ?? 0);
        if ($authUserId <= 0) {
            jsonResponse(['success' => false, 'message' => 'Unauthorized'], 401);
        }
        $assetsDir = __DIR__ . '/assets/';
        foreach (['webp', 'jpg', 'jpeg', 'png'] as $oldExt) {
            $oldFile = $assetsDir . 'auth-hero-custom.' . $oldExt;
            if (is_file($oldFile)) @unlink($oldFile);
        }
        jsonResponse(['success' => true, 'url' => 'assets/auth-hero.jpg']);
        break;

    case 'sync_missing_mal_ids':
        $db = getDB();
        $userId = requireAuth($db);
        $afterId = max(0, (int)($_GET['after_id'] ?? $_POST['after_id'] ?? 0));
        $batchSize = 8;

        $stmtRows = $db->prepare("SELECT id, judul, eps_total FROM animes WHERE user_id = ? AND (mal_id IS NULL OR mal_id = 0) AND id > ? ORDER BY id ASC LIMIT {$batchSize}");
        $stmtRows->execute([$userId, $afterId]);
        $rows = $stmtRows->fetchAll();

        if (!$rows) {
            jsonResponse([
                'success' => true,
                'processed' => 0,
                'resolved' => 0,
                'next_after_id' => $afterId,
                'done' => true,
                'remaining' => 0
            ]);
        }

        // Bangun 1 request multi-alias AniList untuk batch ini (sangat cepat & aman untuk InfinityFree)
        $varDefs = [];
        $pageBlocks = [];
        $variables = [];
        $rowQueryMap = [];
        $qIdx = 0;

        foreach ($rows as $rIdx => $row) {
            $variants = array_slice(buildAniListTitleSearchVariants((string)$row['judul']), 0, 3);
            $aliasesForRow = [];
            foreach ($variants as $vStr) {
                $vName = 'q' . $qIdx;
                $aName = 'a' . $qIdx;
                $qIdx++;
                $varDefs[] = '$' . $vName . ': String';
                $pageBlocks[] = $aName . ': Page(page: 1, perPage: 4) { media(search: $' . $vName . ', type: ANIME) { id idMal title { romaji english native } synonyms episodes } }';
                $variables[$vName] = $vStr;
                $aliasesForRow[] = $aName;
            }
            $rowQueryMap[$rIdx] = $aliasesForRow;
        }

        $resolvedCount = 0;
        $lastId = $afterId;

        if ($varDefs !== []) {
            $gql = 'query (' . implode(', ', $varDefs) . ") {\n  " . implode("\n  ", $pageBlocks) . "\n}";
            $alRes = fetchAniListJson($gql, $variables);
            $root = $alRes['data']['data'] ?? [];

            $stmtUpdateMal = $db->prepare("UPDATE animes SET mal_id = ?, updated_at = updated_at WHERE id = ? AND user_id = ?");

            foreach ($rows as $rIdx => $row) {
                $lastId = (int)$row['id'];
                if (!$alRes['ok'] || !is_array($root)) continue;

                $candidates = [];
                $seenIds = [];
                foreach (($rowQueryMap[$rIdx] ?? []) as $aName) {
                    $mList = $root[$aName]['media'] ?? [];
                    if (!is_array($mList)) continue;
                    foreach ($mList as $cand) {
                        if (!is_array($cand)) continue;
                        $cid = (int)($cand['id'] ?? 0);
                        if ($cid <= 0 || isset($seenIds[$cid])) continue;
                        $seenIds[$cid] = true;
                        $candidates[] = $cand;
                    }
                }

                $bestMal = 0;
                $bestScore = 0;
                foreach ($candidates as $cand) {
                    $cMal = (int)($cand['idMal'] ?? 0);
                    if ($cMal <= 0) continue;
                    $titles = extractAniListMediaTitles($cand);
                    $sc = scoreAnimeTitleCandidate($titles, (string)$row['judul'], (int)($cand['episodes'] ?? 0), (int)($row['eps_total'] ?? 0));
                    if ($sc > $bestScore) {
                        $bestScore = $sc;
                        $bestMal = $cMal;
                    }
                }

                if ($bestMal > 0 && $bestScore >= 85) {
                    $stmtUpdateMal->execute([$bestMal, $lastId, $userId]);
                    $resolvedCount++;
                }
            }
        } else {
            foreach ($rows as $row) {
                $lastId = (int)$row['id'];
            }
        }

        $stmtRem = $db->prepare("SELECT COUNT(*) FROM animes WHERE user_id = ? AND (mal_id IS NULL OR mal_id = 0) AND id > ?");
        $stmtRem->execute([$userId, $lastId]);
        $remaining = (int)$stmtRem->fetchColumn();

        jsonResponse([
            'success' => true,
            'processed' => count($rows),
            'resolved' => $resolvedCount,
            'next_after_id' => $lastId,
            'done' => $remaining === 0,
            'remaining' => $remaining
        ]);
        break;

    case 'export_mal_xml':
        $db = getDB();
        $userId = requireAuth($db);
        $user = getUserById($db, $userId);
        $username = preg_replace('/[^a-zA-Z0-9_\-]/', '_', (string)($user['username'] ?? 'user')) ?: 'user';

        $stmt = $db->prepare("SELECT * FROM animes WHERE user_id = ? ORDER BY judul ASC");
        $stmt->execute([$userId]);
        $rows = $stmt->fetchAll();

        $counts = [
            'watching' => 0,
            'completed' => 0,
            'on_hold' => 0,
            'dropped' => 0,
            'plan_to_watch' => 0,
        ];
        foreach ($rows as $r) {
            $st = (string)($r['status'] ?? 'plan_to_watch');
            if (isset($counts[$st])) {
                $counts[$st]++;
            } else {
                $counts['plan_to_watch']++;
            }
        }

        $totalAnime = count($rows);
        $safeXmlUser = htmlspecialchars((string)($user['username'] ?? 'VaultUser'), ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $lines = [];
        $lines[] = '<?xml version="1.0" encoding="UTF-8" ?>';
        $lines[] = '<!--';
        $lines[] = ' Created by XML Export feature at MyAnimeList.net';
        $lines[] = ' Version 1.1.0';
        $lines[] = '-->';
        $lines[] = '';
        $lines[] = '<myanimelist>';
        $lines[] = '';
        $lines[] = "\t<myinfo>";
        $lines[] = "\t\t<user_id>{$userId}</user_id>";
        $lines[] = "\t\t<user_name>{$safeXmlUser}</user_name>";
        $lines[] = "\t\t<user_export_type>1</user_export_type>";
        $lines[] = "\t\t<user_total_anime>{$totalAnime}</user_total_anime>";
        $lines[] = "\t\t<user_total_watching>{$counts['watching']}</user_total_watching>";
        $lines[] = "\t\t<user_total_completed>{$counts['completed']}</user_total_completed>";
        $lines[] = "\t\t<user_total_onhold>{$counts['on_hold']}</user_total_onhold>";
        $lines[] = "\t\t<user_total_dropped>{$counts['dropped']}</user_total_dropped>";
        $lines[] = "\t\t<user_total_plantowatch>{$counts['plan_to_watch']}</user_total_plantowatch>";
        $lines[] = "\t</myinfo>";
        $lines[] = '';

        foreach ($rows as $r) {
            $malId = (int)($r['mal_id'] ?? 0);
            $judul = (string)($r['judul'] ?? '');
            $epsTotal = max(0, (int)($r['eps_total'] ?? 0));
            $epsWatched = max(0, (int)($r['eps_nonton'] ?? 0));
            $statusStr = mapVaultStatusToMal((string)($r['status'] ?? 'plan_to_watch'));
            $seriesType = ($epsTotal === 1 && preg_match('/\b(movie|film|gekijouban)\b/i', $judul)) ? 'Movie' : 'TV';
            $startDate = formatMalDate($r['created_at'] ?? null);
            $finishDate = ($r['status'] ?? '') === 'completed' ? formatMalDate($r['updated_at'] ?? ($r['created_at'] ?? null)) : '0000-00-00';
            $tags = trim((string)($r['genres'] ?? ''));

            $lines[] = "\t\t<anime>";
            $lines[] = "\t\t\t<series_animedb_id>{$malId}</series_animedb_id>";
            $lines[] = "\t\t\t<series_title>" . wrapXmlCdata($judul) . "</series_title>";
            $lines[] = "\t\t\t<series_type>{$seriesType}</series_type>";
            $lines[] = "\t\t\t<series_episodes>{$epsTotal}</series_episodes>";
            $lines[] = "\t\t\t<my_id>0</my_id>";
            $lines[] = "\t\t\t<my_watched_episodes>{$epsWatched}</my_watched_episodes>";
            $lines[] = "\t\t\t<my_start_date>{$startDate}</my_start_date>";
            $lines[] = "\t\t\t<my_finish_date>{$finishDate}</my_finish_date>";
            $lines[] = "\t\t\t<my_rated></my_rated>";
            $lines[] = "\t\t\t<my_score>0</my_score>";
            $lines[] = "\t\t\t<my_storage></my_storage>";
            $lines[] = "\t\t\t<my_storage_value>0.00</my_storage_value>";
            $lines[] = "\t\t\t<my_status>{$statusStr}</my_status>";
            $lines[] = "\t\t\t<my_comments>" . wrapXmlCdata('') . "</my_comments>";
            $lines[] = "\t\t\t<my_times_watched>0</my_times_watched>";
            $lines[] = "\t\t\t<my_rewatch_value></my_rewatch_value>";
            $lines[] = "\t\t\t<my_priority>LOW</my_priority>";
            $lines[] = "\t\t\t<my_tags>" . wrapXmlCdata($tags) . "</my_tags>";
            $lines[] = "\t\t\t<my_rewatching>0</my_rewatching>";
            $lines[] = "\t\t\t<my_rewatching_ep>0</my_rewatching_ep>";
            $lines[] = "\t\t\t<my_discuss>1</my_discuss>";
            $lines[] = "\t\t\t<my_sns>default</my_sns>";
            $lines[] = "\t\t\t<update_on_import>1</update_on_import>";
            $lines[] = "\t\t</anime>";
            $lines[] = '';
        }

        $lines[] = '</myanimelist>';
        $xmlContent = implode("\n", $lines);

        $fileName = 'animelist_' . $username . '_' . date('Y-m-d') . '.xml';
        header('Content-Type: application/xml; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        header('Content-Length: ' . strlen($xmlContent));
        echo $xmlContent;
        exit;

    case 'export_vault_json':
        $db = getDB();
        $userId = requireAuth($db);
        $user = getUserById($db, $userId);
        $username = preg_replace('/[^a-zA-Z0-9_\-]/', '_', (string)($user['username'] ?? 'user')) ?: 'user';

        $stmtA = $db->prepare("SELECT mal_id, judul, eps_nonton, eps_total, genres, gambar_path, status, is_fav, sort_order FROM animes WHERE user_id = ? ORDER BY id ASC");
        $stmtA->execute([$userId]);
        $animes = $stmtA->fetchAll();

        $stmtW = $db->prepare("SELECT id, nama, anime_asal, umur, bio, is_fav, pict_path, official_pict_url, sort_order FROM waifus WHERE user_id = ? ORDER BY id ASC");
        $stmtW->execute([$userId]);
        $waifus = $stmtW->fetchAll();

        $payload = [
            'app' => 'Anime & Waifu Vault',
            'version' => '1.0',
            'exported_at' => date('c'),
            'username' => $user['username'] ?? '',
            'animes' => $animes,
            'waifus' => $waifus,
        ];
        $jsonBody = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $fileName = 'vault_backup_' . $username . '_' . date('Y-m-d') . '.json';
        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        header('Content-Length: ' . strlen((string)$jsonBody));
        echo $jsonBody;
        exit;

    case 'import_data':
        $db = getDB();
        $userId = requireAuth($db);

        if (empty($_FILES['import_file']['tmp_name']) || !is_uploaded_file($_FILES['import_file']['tmp_name'])) {
            jsonResponse(['success' => false, 'message' => 'Pilih file untuk di-import terlebih dahulu'], 400);
        }

        $fileSize = (int)($_FILES['import_file']['size'] ?? 0);
        if ($fileSize <= 0 || $fileSize > 15 * 1024 * 1024) {
            jsonResponse(['success' => false, 'message' => 'Ukuran file tidak valid (maksimal 15MB)'], 400);
        }

        $rawBytes = (string)file_get_contents($_FILES['import_file']['tmp_name']);
        $parsed = parseUniversalImportPayload($rawBytes);
        if (!$parsed['ok']) {
            jsonResponse(['success' => false, 'message' => $parsed['message'] ?? 'Gagal membaca file import'], 400);
        }

        $importAnimes = $parsed['animes'] ?? [];
        $importWaifus = $parsed['waifus'] ?? [];
        if ($importAnimes === [] && $importWaifus === []) {
            jsonResponse(['success' => false, 'message' => 'Tidak ada data Anime atau Waifu yang ditemukan di dalam file ini'], 400);
        }

        // Preload koleksi user untuk pencocokan O(1) yang cepat
        $stmtExistingA = $db->prepare("SELECT id, mal_id, judul, eps_nonton, eps_total, genres, gambar_path, status, is_fav FROM animes WHERE user_id = ?");
        $stmtExistingA->execute([$userId]);
        $existingAnimes = $stmtExistingA->fetchAll();

        $byMalId = [];
        $byTitle = [];
        $byCompactTitle = [];
        foreach ($existingAnimes as $ea) {
            $eid = (int)$ea['id'];
            $emal = (int)($ea['mal_id'] ?? 0);
            if ($emal > 0) $byMalId[$emal] = $ea;
            $tKey = normalizeAnimeTitleExact((string)$ea['judul']);
            if ($tKey !== '') $byTitle[$tKey] = $ea;
            $cKey = str_replace(' ', '', normalizeAnimeTitleLoose((string)$ea['judul']));
            if ($cKey !== '') $byCompactTitle[$cKey] = $ea;
        }

        $animeAdded = 0;
        $animeUpdated = 0;
        $waifuAdded = 0;
        $waifuUpdated = 0;

        $db->beginTransaction();
        try {
            if ($importAnimes !== []) {
                $stmtInsA = $db->prepare("INSERT INTO animes (user_id, mal_id, judul, eps_nonton, eps_total, genres, gambar_path, status, is_fav) VALUES (?,?,?,?,?,?,?,?,?)");
                $stmtUpdA = $db->prepare("UPDATE animes SET mal_id = COALESCE(?, mal_id), eps_nonton = ?, eps_total = CASE WHEN ? > 0 THEN ? ELSE eps_total END, genres = COALESCE(NULLIF(genres, ''), ?), gambar_path = COALESCE(NULLIF(gambar_path, ''), ?), status = ?, is_fav = GREATEST(is_fav, ?) WHERE id = ? AND user_id = ?");

                foreach ($importAnimes as $ia) {
                    $iMal = (int)($ia['mal_id'] ?? 0);
                    $tKey = normalizeAnimeTitleExact((string)$ia['judul']);
                    $cKey = str_replace(' ', '', normalizeAnimeTitleLoose((string)$ia['judul']));

                    $matched = null;
                    if ($iMal > 0 && isset($byMalId[$iMal])) {
                        $matched = $byMalId[$iMal];
                    } elseif ($tKey !== '' && isset($byTitle[$tKey])) {
                        $matched = $byTitle[$tKey];
                    } elseif ($cKey !== '' && mb_strlen($cKey, 'UTF-8') >= 5 && isset($byCompactTitle[$cKey])) {
                        $matched = $byCompactTitle[$cKey];
                    }

                    if ($matched !== null) {
                        $stmtUpdA->execute([
                            $iMal > 0 ? $iMal : null,
                            (int)$ia['eps_nonton'],
                            (int)$ia['eps_total'],
                            (int)$ia['eps_total'],
                            $ia['genres'],
                            $ia['gambar_path'],
                            $ia['status'],
                            (int)($ia['is_fav'] ?? 0),
                            (int)$matched['id'],
                            $userId
                        ]);
                        $animeUpdated++;
                    } else {
                        $stmtInsA->execute([
                            $userId,
                            $iMal > 0 ? $iMal : null,
                            $ia['judul'],
                            (int)$ia['eps_nonton'],
                            (int)$ia['eps_total'],
                            $ia['genres'],
                            $ia['gambar_path'],
                            $ia['status'],
                            (int)($ia['is_fav'] ?? 0)
                        ]);
                        $newId = (int)$db->lastInsertId();
                        $newEntry = array_merge($ia, ['id' => $newId]);
                        if ($iMal > 0) $byMalId[$iMal] = $newEntry;
                        if ($tKey !== '') $byTitle[$tKey] = $newEntry;
                        if ($cKey !== '') $byCompactTitle[$cKey] = $newEntry;
                        $animeAdded++;
                    }
                }
            }

            if ($importWaifus !== []) {
                $stmtExistingW = $db->prepare("SELECT id, nama FROM waifus WHERE user_id = ?");
                $stmtExistingW->execute([$userId]);
                $byWaifuName = [];
                foreach ($stmtExistingW->fetchAll() as $ew) {
                    $wKey = mb_strtolower(trim((string)$ew['nama']), 'UTF-8');
                    if ($wKey !== '') $byWaifuName[$wKey] = $ew;
                }

                $stmtInsW = $db->prepare("INSERT INTO waifus (user_id, nama, anime_asal, umur, bio, is_fav, pict_path, official_pict_url) VALUES (?,?,?,?,?,?,?,?)");
                $stmtUpdW = $db->prepare("UPDATE waifus SET anime_asal = COALESCE(NULLIF(anime_asal, ''), ?), umur = COALESCE(NULLIF(umur, ''), ?), bio = COALESCE(NULLIF(bio, ''), ?), pict_path = COALESCE(NULLIF(pict_path, ''), ?), official_pict_url = COALESCE(NULLIF(official_pict_url, ''), ?), is_fav = GREATEST(is_fav, ?) WHERE id = ? AND user_id = ?");

                foreach ($importWaifus as $iw) {
                    $wKey = mb_strtolower(trim((string)$iw['nama']), 'UTF-8');
                    if ($wKey !== '' && isset($byWaifuName[$wKey])) {
                        $stmtUpdW->execute([
                            $iw['anime_asal'],
                            $iw['umur'],
                            $iw['bio'],
                            $iw['pict_path'],
                            $iw['official_pict_url'],
                            (int)($iw['is_fav'] ?? 0),
                            (int)$byWaifuName[$wKey]['id'],
                            $userId
                        ]);
                        $waifuUpdated++;
                    } else {
                        $stmtInsW->execute([
                            $userId,
                            $iw['nama'],
                            $iw['anime_asal'],
                            $iw['umur'],
                            $iw['bio'],
                            (int)($iw['is_fav'] ?? 0),
                            $iw['pict_path'],
                            $iw['official_pict_url']
                        ]);
                        $byWaifuName[$wKey] = ['id' => (int)$db->lastInsertId(), 'nama' => $iw['nama']];
                        $waifuAdded++;
                    }
                }
            }

            $db->commit();
        } catch (Throwable $e) {
            if ($db->inTransaction()) $db->rollBack();
            jsonResponse(['success' => false, 'message' => 'Gagal menyimpan data import: ' . $e->getMessage()], 500);
        }

        if ($animeAdded > 0 || $animeUpdated > 0) {
            bumpSyncVersion($db, $userId, 'anime');
        }
        if ($waifuAdded > 0 || $waifuUpdated > 0) {
            bumpSyncVersion($db, $userId, 'waifu');
        }

        $stmtNeedEnrich = $db->prepare("SELECT COUNT(*) FROM animes WHERE user_id = ? AND mal_id IS NOT NULL AND mal_id > 0 AND (gambar_path IS NULL OR gambar_path = '')");
        $stmtNeedEnrich->execute([$userId]);
        $needsEnrich = (int)$stmtNeedEnrich->fetchColumn();

        jsonResponse([
            'success' => true,
            'format' => $parsed['format'] ?? 'unknown',
            'anime_added' => $animeAdded,
            'anime_updated' => $animeUpdated,
            'waifu_added' => $waifuAdded,
            'waifu_updated' => $waifuUpdated,
            'needs_enrich' => $needsEnrich
        ]);
        break;

    case 'enrich_missing_anime_meta':
        $db = getDB();
        $userId = requireAuth($db);
        $afterId = max(0, (int)($_GET['after_id'] ?? $_POST['after_id'] ?? 0));

        $stmtMissing = $db->prepare("SELECT id, mal_id FROM animes WHERE user_id = ? AND mal_id IS NOT NULL AND mal_id > 0 AND (gambar_path IS NULL OR gambar_path = '') AND id > ? ORDER BY id ASC LIMIT 45");
        $stmtMissing->execute([$userId, $afterId]);
        $rows = $stmtMissing->fetchAll();

        if (!$rows) {
            jsonResponse(['success' => true, 'processed' => 0, 'enriched' => 0, 'next_after_id' => $afterId, 'done' => true, 'remaining' => 0]);
        }

        $malIds = [];
        $lastId = $afterId;
        foreach ($rows as $r) {
            $lastId = (int)$r['id'];
            $mid = (int)$r['mal_id'];
            if ($mid > 0) $malIds[] = $mid;
        }
        $malIds = array_values(array_unique($malIds));

        $enrichedCount = 0;
        if ($malIds !== []) {
            $gql = <<<'GRAPHQL'
query ($ids: [Int]) {
  Page(page: 1, perPage: 50) {
    media(idMal_in: $ids, type: ANIME) {
      idMal
      episodes
      genres
      coverImage { extraLarge large }
    }
  }
}
GRAPHQL;
            $alRes = fetchAniListJson($gql, ['ids' => $malIds]);
            $mediaItems = $alRes['data']['data']['Page']['media'] ?? [];
            if ($alRes['ok'] && is_array($mediaItems) && $mediaItems !== []) {
                $metaByMal = [];
                foreach ($mediaItems as $m) {
                    if (!is_array($m)) continue;
                    $mMal = (int)($m['idMal'] ?? 0);
                    if ($mMal <= 0) continue;
                    $cover = (string)($m['coverImage']['extraLarge'] ?? $m['coverImage']['large'] ?? '');
                    $genresStr = is_array($m['genres'] ?? null) ? implode(', ', $m['genres']) : '';
                    $eps = (int)($m['episodes'] ?? 0);
                    $metaByMal[$mMal] = ['cover' => $cover, 'genres' => $genresStr, 'eps' => $eps];
                }

                $stmtUpdMeta = $db->prepare("UPDATE animes SET gambar_path = COALESCE(NULLIF(gambar_path, ''), ?), genres = COALESCE(NULLIF(genres, ''), ?), eps_total = CASE WHEN eps_total = 0 AND ? > 0 THEN ? ELSE eps_total END, updated_at = updated_at WHERE id = ? AND user_id = ?");
                foreach ($rows as $r) {
                    $mMal = (int)$r['mal_id'];
                    if (!isset($metaByMal[$mMal])) continue;
                    $meta = $metaByMal[$mMal];
                    if ($meta['cover'] === '' && $meta['genres'] === '') continue;
                    $stmtUpdMeta->execute([
                        $meta['cover'] !== '' ? $meta['cover'] : null,
                        $meta['genres'] !== '' ? $meta['genres'] : null,
                        $meta['eps'],
                        $meta['eps'],
                        (int)$r['id'],
                        $userId
                    ]);
                    $enrichedCount++;
                }

                if ($enrichedCount > 0) {
                    bumpSyncVersion($db, $userId, 'anime');
                }
            }
        }

        $stmtRem = $db->prepare("SELECT COUNT(*) FROM animes WHERE user_id = ? AND mal_id IS NOT NULL AND mal_id > 0 AND (gambar_path IS NULL OR gambar_path = '') AND id > ?");
        $stmtRem->execute([$userId, $lastId]);
        $remaining = (int)$stmtRem->fetchColumn();

        jsonResponse([
            'success' => true,
            'processed' => count($rows),
            'enriched' => $enrichedCount,
            'next_after_id' => $lastId,
            'done' => $remaining === 0,
            'remaining' => $remaining
        ]);
        break;

    case 'sync_waifu_character_links':
        $db = getDB();
        $userId = requireAuth($db);
        ensureWaifuGalleryTable($db);
        $rawBody = file_get_contents('php://input');
        $payload = json_decode($rawBody ?: '{}', true);
        $items = is_array($payload['items'] ?? null) ? array_slice($payload['items'], 0, 50) : [];
        if (!$items) {
            jsonResponse(['success' => true, 'updated' => []]);
        }

        $stmtFindW = $db->prepare("SELECT id, anime_asal, pict_path, official_pict_url FROM waifus WHERE id = ? AND user_id = ? LIMIT 1");
        $stmtUpdW = $db->prepare("UPDATE waifus SET anime_asal = ?, pict_path = ?, official_pict_url = ? WHERE id = ? AND user_id = ?");
        $stmtGetGallery = $db->prepare("SELECT id, image_path FROM waifu_gallery WHERE waifu_id = ? ORDER BY id ASC");
        $stmtUpdGallery = $db->prepare("UPDATE waifu_gallery SET image_path = ? WHERE id = ?");
        $stmtDelGallery = $db->prepare("DELETE FROM waifu_gallery WHERE id = ?");
        $stmtInsGallery = $db->prepare("INSERT INTO waifu_gallery (waifu_id, image_path) VALUES (?, ?)");
        $updatedRows = [];

        foreach ($items as $item) {
            $wid = (int)($item['id'] ?? 0);
            if ($wid <= 0) continue;
            $stmtFindW->execute([$wid, $userId]);
            $row = $stmtFindW->fetch();
            if (!$row) continue;

            $curOrigin = trim((string)($row['anime_asal'] ?? ''));
            $curPict = trim((string)($row['pict_path'] ?? ''));
            $curOfficial = trim((string)($row['official_pict_url'] ?? ''));
            $newOrigin = trim((string)($item['anime_asal'] ?? ''));
            $newOfficial = trim((string)($item['official_pict_url'] ?? ''));

            $finalOrigin = $curOrigin;
            if ($newOrigin !== '' && ($curOrigin === '' || strcasecmp($curOrigin, 'Unknown Origin') === 0)) {
                $finalOrigin = $newOrigin;
            }

            $finalOfficial = $curOfficial;
            $finalPict = $curPict;
            $isCustomLocalPict = ($curPict !== '' && !str_starts_with($curPict, 'http') && !str_contains($curPict, 'dicebear.com'));
            $isValidRemoteOfficial = ($newOfficial !== '' && str_starts_with($newOfficial, 'http') && !str_contains($newOfficial, 'dicebear.com'));
            if ($isValidRemoteOfficial) {
                $finalOfficial = $newOfficial;
                if (!$isCustomLocalPict) {
                    $finalPict = $newOfficial;
                }
            }

            $waifuChanged = ($finalOrigin !== $curOrigin || $finalPict !== $curPict || $finalOfficial !== $curOfficial);
            if ($waifuChanged) {
                $stmtUpdW->execute([$finalOrigin, $finalPict, $finalOfficial, $wid, $userId]);
            }

            $galleryChanged = false;
            if ($isValidRemoteOfficial && ($waifuChanged || !empty($item['sync_gallery']))) {
                $stmtGetGallery->execute([$wid]);
                $gRows = $stmtGetGallery->fetchAll();
                $hasNewGallery = false;
                $staleHttpIds = [];
                foreach ($gRows as $gRow) {
                    $gp = trim((string)($gRow['image_path'] ?? ''));
                    if ($gp === $newOfficial) {
                        $hasNewGallery = true;
                    } elseif ($gp !== '' && str_starts_with($gp, 'http')) {
                        // Hanya sinkronkan entri URL eksternal bawaan API; upload lokal (uploads/) tetap aman.
                        $staleHttpIds[] = (int)$gRow['id'];
                    }
                }

                if (!empty($staleHttpIds)) {
                    if (!$hasNewGallery) {
                        $firstId = array_shift($staleHttpIds);
                        $stmtUpdGallery->execute([$newOfficial, $firstId]);
                        $galleryChanged = true;
                    }
                    foreach ($staleHttpIds as $delId) {
                        $stmtDelGallery->execute([$delId]);
                        $galleryChanged = true;
                    }
                } elseif (!$hasNewGallery) {
                    $stmtInsGallery->execute([$wid, $newOfficial]);
                    $galleryChanged = true;
                }
            }

            if ($waifuChanged || $galleryChanged) {
                $updatedRows[] = [
                    'id' => $wid,
                    'anime_asal' => $finalOrigin,
                    'pict_path' => $finalPict,
                    'official_pict_url' => $finalOfficial
                ];
            }
        }

        if ($updatedRows !== []) {
            bumpSyncVersion($db, $userId, 'waifu');
        }
        jsonResponse(['success' => true, 'updated' => $updatedRows]);
        break;

    default:
        jsonResponse(['error' => 'Action tidak dikenal'], 404);
}
?>