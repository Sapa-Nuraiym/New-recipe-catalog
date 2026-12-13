<?php
$pageTitle = 'Басты бет';
require 'includes/header.php';
$st = db()->prepare(recipe_select() . ' ORDER BY r.id DESC LIMIT 6');
$st->execute([':uid' => current_uid()]);
$latest = $st->fetchAll();
?>
<section class="hero">
  <div class="big">🍳🥗🍰</div>
  <h1>Рецепттер каталогы</h1>
  <p>Дәмді рецепттерді тап, өзіңдікін қос, ұнағанын таңдаулыға сақта! 😋</p>
  <div class="actions center">
    <a class="btn" href="recipes.php">📚 Рецепттер каталогы</a>
    <?php if (is_logged()): ?>
      <a class="btn alt" href="add_recipe.php">➕ Рецепт қосу</a>
      <a class="btn alt" href="my_recipes.php">👩‍🍳 Менің рецепттерім</a>
      <a class="btn alt" href="favorites.php">⭐ Менің таңдаулыларым</a>
      <form method="post" action="logout.php" class="inline"><?= csrf_field() ?><button class="btn ghost">🚪 Шығу</button></form>
    <?php else: ?>
      <a class="btn alt" href="register.php">📝 Тіркелу</a>
      <a class="btn alt" href="login.php">🔑 Кіру</a>
    <?php endif; ?>
  </div>
</section>

<h2>🍽️ Категориялар</h2>
<div class="cats">
  <?php foreach (categories() as $c): ?>
    <a class="cat" href="recipes.php?cat=<?= (int)$c['id'] ?>"><span><?= e($c['emoji']) ?></span><?= e($c['name']) ?></a>
  <?php endforeach; ?>
</div>

<h2>🆕 Соңғы рецепттер</h2>
<?php if (!$latest): ?>
  <p class="empty">🥣 Әзірге рецепт жоқ. Алғашқысын қосып көр!</p>
<?php else: ?>
  <div class="grid"><?php foreach ($latest as $r) include 'includes/card.php'; ?></div>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>
