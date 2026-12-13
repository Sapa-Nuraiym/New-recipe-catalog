<?php
require 'includes/functions.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: recipes.php'); exit; }
csrf_check();

$rid  = (int)($_POST['recipe_id'] ?? 0);
$body = clean_comment((string)($_POST['body'] ?? ''));
$back = 'recipe.php?id=' . $rid . '#comments';

$ex = db()->prepare('SELECT COUNT(*) FROM recipes WHERE id = ?');
$ex->execute([$rid]);
if (!$ex->fetchColumn()) { flash('Рецепт табылмады.', 'err'); header('Location: recipes.php'); exit; }

$len = mb_strlen($body);
if ($len < 2 || $len > 500) {
    flash('Пікір 2–500 таңба болуы керек.', 'err');
} elseif (time() - ($_SESSION['last_comment'] ?? 0) < 15) {   // спамнан қорғау
    flash('Тым жиі жазып жатырсыз. 15 секундтан кейін қайталаңыз ⏳', 'err');
} else {
    db()->prepare('INSERT INTO comments (recipe_id, user_id, body) VALUES (?,?,?)')
        ->execute([$rid, current_uid(), $body]);
    $_SESSION['last_comment'] = time();
    flash('Пікір қосылды 💬');
}
header('Location: ' . $back); exit;
