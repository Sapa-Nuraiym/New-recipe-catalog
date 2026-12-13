<?php
require 'includes/functions.php';
require_login();
$pageTitle = 'Менің рецепттерім';
require 'includes/header.php';
$st = db()->prepare(recipe_select() . ' WHERE r.user_id = :uid2 ORDER BY r.id DESC');
$st->execute([':uid' => current_uid(), ':uid2' => current_uid()]);
$rows = $st->fetchAll();
?>
<h1>👩‍🍳 Менің рецепттерім</h1>
<p><a class="btn" href="add_recipe.php">➕ Рецепт қосу</a></p>
<?php if (!$rows): ?>
  <p class="empty">🥣 Сенің рецептің жоқ. Алғашқысын қос!</p>
<?php else: ?>
  <div class="grid">
  <?php foreach ($rows as $r): include 'includes/card.php'; endforeach; ?>
  </div>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>
