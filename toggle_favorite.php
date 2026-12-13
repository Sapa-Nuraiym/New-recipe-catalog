<?php
require 'includes/functions.php';
require_login();
$back = 'recipes.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $rid = (int)($_POST['recipe_id'] ?? 0);
    $b = $_POST['back'] ?? '';
    if (preg_match('/^[a-z_]+\.php(\?[A-Za-z0-9=&_%.+-]*)?$/', $b)) $back = $b;
    $ex = db()->prepare('SELECT COUNT(*) FROM recipes WHERE id = ?'); $ex->execute([$rid]);
    if ($ex->fetchColumn()) {
        $c = db()->prepare('SELECT COUNT(*) FROM favorites WHERE user_id = ? AND recipe_id = ?');
        $c->execute([current_uid(), $rid]);
        if ($c->fetchColumn()) {
            db()->prepare('DELETE FROM favorites WHERE user_id = ? AND recipe_id = ?')->execute([current_uid(), $rid]);
            flash('Таңдаулыдан алынды 💔');
        } else {
            db()->prepare('INSERT INTO favorites (user_id, recipe_id) VALUES (?,?)')->execute([current_uid(), $rid]);
            flash('Таңдаулыға сақталды ⭐');
        }
    }
}
header('Location: ' . $back); exit;
