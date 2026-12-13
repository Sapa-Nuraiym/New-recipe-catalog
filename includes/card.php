<?php /* $r — рецепт жолы */ ?>
<article class="card">
  <div class="card-emoji"><?= e($r['emoji']) ?></div>
  <span class="badge"><?= e($r['cat_emoji'] . ' ' . $r['cat_name']) ?></span>
  <h3><a href="recipe.php?id=<?= (int)$r['id'] ?>"><?= e($r['title']) ?></a></h3>
  <p class="muted">⏱️ <?= (int)$r['cook_time'] ?> мин &nbsp; 👤 <?= e($r['username']) ?> &nbsp; 📅 <?= e(substr($r['created_at'], 0, 10)) ?> &nbsp; 💬 <?= (int)$r['comment_count'] ?></p>
  <p><?= e(mb_strimwidth($r['description'], 0, 90, '…')) ?></p>
  <div class="actions">
    <a class="btn small" href="recipe.php?id=<?= (int)$r['id'] ?>">👀 Қарау</a>
    <?php if (is_logged() && $r['user_id'] == current_uid()): ?><a class="btn small alt" href="edit_recipe.php?id=<?= (int)$r['id'] ?>">✏️ Өңдеу</a><?php endif; ?>
    <?php if (is_logged()): ?>
    <form method="post" action="toggle_favorite.php" class="inline">
      <?= csrf_field() ?>
      <input type="hidden" name="recipe_id" value="<?= (int)$r['id'] ?>">
      <input type="hidden" name="back" value="<?= e(basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)) . (empty($_SERVER['QUERY_STRING']) ? '' : '?' . $_SERVER['QUERY_STRING'])) ?>">
      <button class="btn small <?= $r['is_fav'] ? 'fav-on' : 'ghost' ?>"><?= $r['is_fav'] ? '⭐ Сақталған' : '☆ Таңдаулыға' ?></button>
    </form>
    <?php endif; ?>
  </div>
</article>
