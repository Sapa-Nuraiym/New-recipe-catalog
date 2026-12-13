<?php
require 'includes/functions.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: recipes.php'); exit; }
csrf_check();

$cid = (int)($_POST['id'] ?? 0);
$st = db()->prepare('SELECT c.id, c.user_id, c.recipe_id, r.user_id AS owner_id
                     FROM comments c JOIN recipes r ON r.id = c.recipe_id WHERE c.id = ?');
$st->execute([$cid]);
$c = $st->fetch();
if (!$c) { flash('Пікір табылмады.', 'err'); header('Location: recipes.php'); exit; }

// Пікірді жазған адам НЕМЕСЕ рецепт иесі ғана жоя алады
if ($c['user_id'] == current_uid() || $c['owner_id'] == current_uid()) {
    db()->prepare('DELETE FROM comments WHERE id = ?')->execute([$cid]);
    flash('Пікір жойылды 🗑️');
} else {
    http_response_code(403);
    flash('Бұл пікірді жоюға рұқсатыңыз жоқ.', 'err');
}
header('Location: recipe.php?id=' . (int)$c['recipe_id'] . '#comments'); exit;
