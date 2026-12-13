<?php require_once __DIR__ . '/functions.php'; $flash = flash(); ?>
<!DOCTYPE html>
<html lang="kk">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'Рецепттер каталогы') ?> 🍴</title>
<link rel="stylesheet" href="assets/style.css">
<script src="assets/app.js" defer></script>
</head>
<body>
<div class="floaters" aria-hidden="true"><span>🍕</span><span>🍰</span><span>🥑</span><span>🍓</span><span>🍩</span><span>🥐</span></div>
<header class="top">
  <a class="logo" href="index.php">🍴 Рецепттер</a>
  <nav>
    <a href="index.php">🏠 Басты бет</a>
    <a href="recipes.php">📚 Рецепттер каталогы</a>
    <?php if (is_logged()): ?>
      <a href="add_recipe.php">➕ Рецепт қосу</a>
      <a href="my_recipes.php">👩‍🍳 Менің рецепттерім</a>
      <a href="favorites.php">⭐ Менің таңдаулыларым</a>
      <form method="post" action="logout.php" class="inline"><?= csrf_field() ?><button class="linkbtn">🚪 Шығу (<?= e($_SESSION['username']) ?>)</button></form>
    <?php else: ?>
      <a href="register.php">📝 Тіркелу</a>
      <a href="login.php">🔑 Кіру</a>
    <?php endif; ?>
  </nav>
</header>
<main class="wrap">
<?php if ($flash): ?><div class="flash <?= $flash[1] ?>"><?= e($flash[0]) ?></div><?php endif; ?>
