<?php
require 'includes/functions.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $st = db()->prepare('DELETE FROM recipes WHERE id = ? AND user_id = ?');
    $st->execute([(int)($_POST['id'] ?? 0), current_uid()]);
    flash($st->rowCount() ? 'Рецепт жойылды 🗑️' : 'Жою мүмкін болмады.', $st->rowCount() ? 'ok' : 'err');
}
header('Location: my_recipes.php'); exit;
