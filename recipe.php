<?php
require 'includes/functions.php';
$id = (int)($_GET['id'] ?? 0);
$st = db()->prepare(recipe_select() . ' WHERE r.id = :id');
$st->execute([':uid' => current_uid(), ':id' => $id]);
$r = $st->fetch();
if (!$r) { http_response_code(404); $pageTitle = 'Табылмады'; require 'includes/header.php'; echo '<p class="empty">😢 Рецепт табылмады.</p>'; require 'includes/footer.php'; exit; }

$cs = db()->prepare('SELECT c.*, u.username FROM comments c JOIN users u ON u.id = c.user_id WHERE c.recipe_id = ? ORDER BY c.created_at DESC, c.id DESC');
$cs->execute([$id]);
$comments = $cs->fetchAll();

$pageTitle = $r['title'];
require 'includes/header.php';
$mine = is_logged() && $r['user_id'] == current_uid();
?>
<article class="detail">
  <div class="card-emoji huge"><?= e($r['emoji']) ?></div>
  <span class="badge"><?= e($r['cat_emoji'] . ' ' . $r['cat_name']) ?></span>
  <h1><?= e($r['title']) ?></h1>
  <p class="muted">⏱️ <?= (int)$r['cook_time'] ?> мин &nbsp; 👤 <?= e($r['username']) ?> &nbsp; 📅 <?= e(substr($r['created_at'], 0, 10)) ?></p>
  <p><?= e($r['description']) ?></p>
  <h2>🧂 Құрамы</h2>
  <p class="pre"><?= e($r['ingredients']) ?></p>
  <h2>👨‍🍳 Дайындау әдісі</h2>
  <p class="pre"><?= e($r['instructions']) ?></p>
  <div class="actions">
    <a class="btn ghost" href="recipes.php">⬅️ Каталогқа</a>
    <?php if (is_logged()): ?>
    <form method="post" action="toggle_favorite.php" class="inline">
      <?= csrf_field() ?><input type="hidden" name="recipe_id" value="<?= (int)$r['id'] ?>">
      <input type="hidden" name="back" value="recipe.php?id=<?= (int)$r['id'] ?>">
      <button class="btn <?= $r['is_fav'] ? 'fav-on' : 'alt' ?>"><?= $r['is_fav'] ? '⭐ Сақталған' : '☆ Таңдаулыға сақтау' ?></button>
    </form>
    <?php endif; ?>
    <?php if ($mine): ?>
      <a class="btn alt" href="edit_recipe.php?id=<?= (int)$r['id'] ?>">✏️ Өңдеу</a>
      <form method="post" action="delete_recipe.php" class="inline" data-confirm="Рецептті жою керек пе? 🗑️">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn danger">🗑️ Жою</button>
      </form>
    <?php endif; ?>
  </div>

  <section id="comments" class="comments">
    <h2>💬 Пікірлер (<?= count($comments) ?>)</h2>

    <?php if (is_logged()): ?>
    <form method="post" action="add_comment.php" class="form comment-form">
      <?= csrf_field() ?>
      <input type="hidden" name="recipe_id" value="<?= (int)$r['id'] ?>">
      <label>✍️ Пікіріңізді жазыңыз
        <textarea id="comment-body" name="body" rows="3" minlength="2" maxlength="500" required placeholder="Рецепт қалай болды? 😋"></textarea>
      </label>
      <div class="actions"><button class="btn small">📨 Жіберу</button><span class="muted"><span id="comment-count">0</span>/500</span></div>
    </form>
    <?php else: ?>
      <p class="empty small-empty">🔐 Пікір жазу үшін <a href="login.php">кіріңіз</a> немесе <a href="register.php">тіркеліңіз</a>.</p>
    <?php endif; ?>

    <?php if (!$comments): ?>
      <p class="muted">🙊 Әзірге пікір жоқ. Бірінші болып жазыңыз!</p>
    <?php endif; ?>
    <?php foreach ($comments as $cm): ?>
      <div class="comment">
        <div class="comment-head">
          <b>👤 <?= e($cm['username']) ?></b>
          <span class="muted">📅 <?= e(substr($cm['created_at'], 0, 16)) ?></span>
          <?php if (is_logged() && ($cm['user_id'] == current_uid() || $mine)): ?>
          <form method="post" action="delete_comment.php" class="inline" data-confirm="Пікірді жою керек пе?">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$cm['id'] ?>">
            <button class="linkbtn del" title="Жою">🗑️</button>
          </form>
          <?php endif; ?>
        </div>
        <p class="pre"><?= e($cm['body']) ?></p>
      </div>
    <?php endforeach; ?>
  </section>
</article>
<?php require 'includes/footer.php'; ?>
