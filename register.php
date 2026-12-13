<?php
require 'includes/functions.php';
if (is_logged()) { header('Location: index.php'); exit; }
$errors = []; $u = ''; $m = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $u = trim($_POST['username'] ?? ''); $m = trim($_POST['email'] ?? '');
    $p = $_POST['password'] ?? ''; $p2 = $_POST['password2'] ?? '';
    if (mb_strlen($u) < 3 || mb_strlen($u) > 30 || !preg_match('/^[\p{L}\p{N}_]+$/u', $u)) $errors[] = 'Аты 3–30 таңба: әріп, сан немесе _ ғана.';
    if (!filter_var($m, FILTER_VALIDATE_EMAIL) || mb_strlen($m) > 100) $errors[] = 'Email дұрыс емес.';
    if (mb_strlen($p) < 6 || strlen($p) > 72) $errors[] = 'Құпиясөз 6–72 таңба болсын.';
    if ($p !== $p2) $errors[] = 'Құпиясөздер сәйкес келмейді.';
    if (!$errors) {
        $c = db()->prepare('SELECT COUNT(*) FROM users WHERE username = ? OR email = ?');
        $c->execute([$u, $m]);
        if ($c->fetchColumn() > 0) $errors[] = 'Мұндай аты немесе email бар.';
    }
    if (!$errors) {
        db()->prepare('INSERT INTO users (username, email, password_hash) VALUES (?,?,?)')
            ->execute([$u, $m, password_hash($p, PASSWORD_DEFAULT)]);
        flash('Тіркелу сәтті! Енді кіріңіз 🎉');
        header('Location: login.php'); exit;
    }
}
$pageTitle = 'Тіркелу';
require 'includes/header.php';
?>
<div class="box"><h1>📝 Тіркелу</h1>
<?php if ($errors): ?><div class="flash err"><?php foreach ($errors as $er) echo '• ' . e($er) . '<br>'; ?></div><?php endif; ?>
<form method="post" class="form">
  <?= csrf_field() ?>
  <label>👤 Пайдаланушы аты <input name="username" value="<?= e($u) ?>" required></label>
  <label>📧 Email <input type="email" name="email" value="<?= e($m) ?>" required></label>
  <label>🔒 Құпиясөз <input type="password" name="password" required></label>
  <label>🔒 Құпиясөзді қайталаңыз <input type="password" name="password2" required></label>
  <button class="btn">🎉 Тіркелу</button>
</form>
<p>Аккаунт бар ма? <a href="login.php">🔑 Кіру</a></p></div>
<?php require 'includes/footer.php'; ?>
