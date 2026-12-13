<?php
require_once __DIR__ . '/../config.php';
// ---- Қауіпсіздік тақырыптары (XSS, clickjacking, MIME-sniffing қорғанысы) ----
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: same-origin');
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self'; script-src 'self'; form-action 'self'; frame-ancestors 'none'; base-uri 'self'");
}
// ---- Сессияны қорғау ----
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']),
    ]);
    session_start();
}

const EMOJIS = ['🍳','🥞','🥐','🥗','🍲','🍜','🍛','🍝','🍕','🍗','🥘','🍣','🍰','🧁','🍪','🍩','🍨','🍽️'];

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function is_logged(): bool { return isset($_SESSION['user_id']); }
function current_uid(): int { return (int)($_SESSION['user_id'] ?? 0); }
function require_login(): void {
    if (!is_logged()) { flash('Алдымен жүйеге кіріңіз 🔐', 'err'); header('Location: login.php'); exit; }
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_check(): void {
    if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'])) {
        http_response_code(400); exit('Қауіпсіздік қатесі (CSRF). Бетті жаңартып көріңіз.');
    }
}
function flash(?string $msg = null, string $type = 'ok') {
    if ($msg !== null) { $_SESSION['flash'] = [$msg, $type]; return null; }
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}
function categories(): array { return db()->query('SELECT * FROM categories ORDER BY id')->fetchAll(); }

function recipe_select(): string {
    return "SELECT r.*, c.name AS cat_name, c.emoji AS cat_emoji, u.username,
            (SELECT COUNT(*) FROM favorites f WHERE f.user_id = :uid AND f.recipe_id = r.id) AS is_fav,
            (SELECT COUNT(*) FROM comments cm WHERE cm.recipe_id = r.id) AS comment_count
            FROM recipes r JOIN categories c ON c.id = r.category_id JOIN users u ON u.id = r.user_id ";
}

// Рецепт формасын тексеру (валидация)
function validate_recipe(array $in): array {
    $errors = [];
    $cats = array_column(categories(), 'id');
    $d = [
        'title' => trim($in['title'] ?? ''),
        'category_id' => (int)($in['category_id'] ?? 0),
        'emoji' => $in['emoji'] ?? '🍽️',
        'description' => trim($in['description'] ?? ''),
        'ingredients' => trim($in['ingredients'] ?? ''),
        'instructions' => trim($in['instructions'] ?? ''),
        'cook_time' => (int)($in['cook_time'] ?? 0),
    ];
    $len = fn($s) => mb_strlen($s);
    if ($len($d['title']) < 3 || $len($d['title']) > 100) $errors[] = 'Атауы 3–100 таңба болуы керек.';
    if (!in_array($d['category_id'], $cats, true)) $errors[] = 'Категорияны таңдаңыз.';
    if (!in_array($d['emoji'], EMOJIS, true)) $d['emoji'] = '🍽️';
    if ($len($d['description']) > 255) $errors[] = 'Қысқаша сипаттама 255 таңбадан аспауы керек.';
    if ($len($d['ingredients']) < 5 || $len($d['ingredients']) > 3000) $errors[] = 'Құрамы 5–3000 таңба болуы керек.';
    if ($len($d['instructions']) < 10 || $len($d['instructions']) > 8000) $errors[] = 'Дайындау әдісі 10–8000 таңба болуы керек.';
    if ($d['cook_time'] < 1 || $d['cook_time'] > 1440) $errors[] = 'Дайындау уақыты 1–1440 минут аралығында болсын.';
    return [$errors, $d];
}

// Пікір мәтінін тазалау: басқару таңбаларын алып тастау, бос орындарды реттеу
function clean_comment(string $s): string {
    $s = preg_replace('/[^\P{C}\n]+/u', '', $s) ?? '';   // көрінбейтін/басқару таңбалары
    $s = preg_replace("/\n{3,}/", "\n\n", str_replace("\r", '', $s));
    return trim($s);
}
