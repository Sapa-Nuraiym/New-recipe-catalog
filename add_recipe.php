<?php
require 'includes/functions.php';
require_login();
$errors = [];
$d = ['title'=>'','category_id'=>0,'emoji'=>'🍽️','description'=>'','ingredients'=>'','instructions'=>'','cook_time'=>30];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    [$errors, $d] = validate_recipe($_POST);
    if (!$errors) {
        db()->prepare('INSERT INTO recipes (user_id, category_id, title, emoji, description, ingredients, instructions, cook_time) VALUES (?,?,?,?,?,?,?,?)')
            ->execute([current_uid(), $d['category_id'], $d['title'], $d['emoji'], $d['description'], $d['ingredients'], $d['instructions'], $d['cook_time']]);
        flash('Рецепт қосылды! 🎉');
        header('Location: my_recipes.php'); exit;
    }
}
$pageTitle = 'Рецепт қосу'; $btn = '💾 Сақтау';
require 'includes/header.php';
echo '<div class="box wide"><h1>➕ Жаңа рецепт</h1>';
include 'includes/form.php';
echo '</div>';
require 'includes/footer.php';
