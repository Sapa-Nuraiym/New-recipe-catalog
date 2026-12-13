<?php
require 'includes/functions.php';
if (is_logged()) { header('Location: index.php'); exit; }
$error = ''; $id = '';
const MAX_FAILS = 5; const LOCK_SECONDS = 60;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $locked = ($_SESSION['lock_until'] ?? 0) > time();
    if ($locked) {
        $error = 'Тым көп қате әрекет. ' . ($_SESSION['lock_until'] - time()) . ' секундтан кейін қайталаңыз ⏳';
    } else {
        $id = trim($_POST['login'] ?? ''); $p = $_POST['password'] ?? '';
        $st = db()->prepare('SELECT * FROM users WHERE email = ? OR username = ? LIMIT 1');
        $st->execute([$id, $id]);
        $user = $st->fetch();
        // Пайдаланушы табылмаса да хэшті тексереміз (уақыт бойынша ақпарат жібермеу үшін)
        $hash = $user['password_hash'] ?? '$2y$10$usesomesillystringforsaltuYb2cV3d1m1m1m1m1m1m1m1m1m1m1m';
        if (password_verify($p, $hash) && $user) {
            session_regenerate_id(true);
            unset($_SESSION['fails'], $_SESSION['lock_until']);
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['username'] = $user['username'];
            flash('Қош келдіңіз, ' . $user['username'] . '! 👋');
            header('Location: index.php'); exit;
        }
        $_SESSION['fails'] = ($_SESSION['fails'] ?? 0) + 1;
        if ($_SESSION['fails'] >= MAX_FAILS) { $_SESSION['lock_until'] = time() + LOCK_SECONDS; $_SESSION['fails'] = 0; }
        $error = 'Аты/email немесе құпиясөз қате.';
    }
}
$pageTitle = 'Кіру';
require 'includes/header.php';
?>
<div class="box"><h1>🔑 Кіру</h1>
<?php if ($error): ?><div class="flash err"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="form">
  <?= csrf_field() ?>
  <label>👤 Email немесе пайдаланушы аты <input name="login" value="<?= e($id) ?>" required maxlength="100"></label>
  <label>🔒 Құпиясөз <input type="password" name="password" required></label>
  <button class="btn">🚀 Кіру</button>
</form>
<p>Аккаунтың жоқ па? <a href="register.php">📝 Тіркелу</a></p></div>
<?php require 'includes/footer.php'; ?>
