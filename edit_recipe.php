<?php
require 'includes/functions.php';
require_login();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$st = db()->prepare('SELECT * FROM recipes WHERE id = ? AND user_id = ?');
$st->execute([$id, current_uid()]);
$d = $st->fetch();
if (!$d) { flash('Рецепт табылмады немесе сізге тиесілі емес.', 'err'); header('Location: my_recipes.php'); exit; }
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    [$errors, $d] = validate_recipe($_POST);
    if (!$errors) {
        db()->prepare('UPDATE recipes SET category_id=?, title=?, emoji=?, description=?, ingredients=?, instructions=?, cook_time=? WHERE id=? AND user_id=?')
            ->execute([$d['category_id'], $d['title'], $d['emoji'], $d['description'], $d['ingredients'], $d['instructions'], $d['cook_time'], $id, current_uid()]);
        flash('Рецепт жаңартылды! ✅');
        header('Location: recipe.php?id=' . $id); exit;
    }
}
$pageTitle = 'Рецептті өңдеу'; $btn = '💾 Жаңарту';
require 'includes/header.php';
echo '<div class="box wide"><h1>✏️ Рецептті өңдеу</h1>';
include 'includes/form.php';
echo '</div>';
require 'includes/footer.php';
