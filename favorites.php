<?php
require 'includes/functions.php';
require_login();
$pageTitle = 'Менің таңдаулыларым';
require 'includes/header.php';
$st = db()->prepare(recipe_select() . ' JOIN favorites fv ON fv.recipe_id = r.id WHERE fv.user_id = :uid2 ORDER BY fv.created_at DESC');
$st->execute([':uid' => current_uid(), ':uid2' => current_uid()]);
$rows = $st->fetchAll();
?>
<h1>⭐ Менің таңдаулыларым</h1>
<?php if (!$rows): ?>
  <p class="empty">💔 Таңдаулы жоқ. <a href="recipes.php">Каталогтан</a> ұнағанын сақта!</p>
<?php else: ?>
  <div class="grid"><?php foreach ($rows as $r) include 'includes/card.php'; ?></div>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>
