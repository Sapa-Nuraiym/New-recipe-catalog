<?php
$pageTitle = 'Рецепттер каталогы';
require 'includes/header.php';

// ---- 1. Сүзгілерді алу және тексеру ----
$q    = trim($_GET['q'] ?? '');
$cat  = (int)($_GET['cat'] ?? 0);
$from = $_GET['from'] ?? '';
$to   = $_GET['to'] ?? '';
$sort = $_GET['sort'] ?? 'new';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 6;

$validDate = function ($d) {
    $dt = DateTime::createFromFormat('Y-m-d', $d);
    return $dt && $dt->format('Y-m-d') === $d;
};
if ($from !== '' && !$validDate($from)) $from = '';
if ($to   !== '' && !$validDate($to))   $to = '';
if ($q !== '' && mb_strlen($q) > 100) $q = mb_substr($q, 0, 100);

// Сұрыптау: тек рұқсат етілген нұсқалар (SQL injection-нан қорғау)
$sorts = [
    'new'       => ['🆕 Жаңалары алдымен',        'r.created_at DESC, r.id DESC'],
    'old'       => ['📅 Ескілері алдымен',        'r.created_at ASC, r.id ASC'],
    'title'     => ['🔤 Атауы бойынша (А–Я)',     'r.title ASC'],
    'time_asc'  => ['⚡ Тез дайындалатындар',      'r.cook_time ASC, r.id DESC'],
    'time_desc' => ['🐢 Ұзақ дайындалатындар',    'r.cook_time DESC, r.id DESC'],
];
if (!isset($sorts[$sort])) $sort = 'new';

// ---- 2. WHERE шарттарын құру ----
$where = ' WHERE 1=1';
$params = [];
if ($cat > 0) { $where .= ' AND r.category_id = :cat'; $params[':cat'] = $cat; }
if ($q !== '') {
    $where .= ' AND (r.title LIKE :q1 OR r.ingredients LIKE :q2)';
    $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q) . '%';
    $params[':q1'] = $like; $params[':q2'] = $like;
}
if ($from !== '') { $where .= ' AND r.created_at >= :dfrom'; $params[':dfrom'] = $from . ' 00:00:00'; }
if ($to   !== '') { $where .= ' AND r.created_at < :dto';    $params[':dto'] = date('Y-m-d', strtotime($to . ' +1 day')) . ' 00:00:00'; }

// ---- 3. Жалпы саны және пагинация ----
$cnt = db()->prepare('SELECT COUNT(*) FROM recipes r' . $where);
$cnt->execute($params);
$total = (int)$cnt->fetchColumn();
$pages = max(1, (int)ceil($total / $perPage));
if ($page > $pages) $page = $pages;
$offset = ($page - 1) * $perPage;

// ---- 4. Деректерді алу ----
$sql = recipe_select() . $where . ' ORDER BY ' . $sorts[$sort][1] . ' LIMIT ' . $perPage . ' OFFSET ' . $offset;
$st = db()->prepare($sql);
$st->execute($params + [':uid' => current_uid()]);
$rows = $st->fetchAll();

// Пагинация сілтемелеріне сүзгілерді сақтау
function page_url(int $p): string {
    $keep = array_filter([
        'q' => $_GET['q'] ?? '', 'cat' => $_GET['cat'] ?? '', 'from' => $_GET['from'] ?? '',
        'to' => $_GET['to'] ?? '', 'sort' => $_GET['sort'] ?? '',
    ], fn($v) => $v !== '' && $v !== '0');
    $keep['page'] = $p;
    return 'recipes.php?' . http_build_query($keep);
}
?>
<h1>📚 Рецепттер каталогы</h1>

<form method="get" class="filter">
  <input name="q" placeholder="🔍 Атауы немесе құрамы бойынша іздеу..." value="<?= e($q) ?>" maxlength="100">
  <select name="cat">
    <option value="0">🍽️ Барлық категория</option>
    <?php foreach (categories() as $c): ?>
      <option value="<?= $c['id'] ?>" <?= $cat === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['emoji'] . ' ' . $c['name']) ?></option>
    <?php endforeach; ?>
  </select>
  <label class="dt">📅 Қосылған күні: бастап <input type="date" name="from" value="<?= e($from) ?>"></label>
  <label class="dt">дейін <input type="date" name="to" value="<?= e($to) ?>"></label>
  <select name="sort">
    <?php foreach ($sorts as $k => $s): ?>
      <option value="<?= $k ?>" <?= $sort === $k ? 'selected' : '' ?>><?= e($s[0]) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn small">🔎 Іздеу</button>
  <a class="btn small ghost" href="recipes.php">♻️ Тазалау</a>
</form>

<p class="muted">Табылды: <b><?= $total ?></b> рецепт · <?= $page ?>-бет / <?= $pages ?></p>

<?php if (!$rows): ?>
  <p class="empty">🙈 Ештеңе табылмады. Сүзгілерді өзгертіп көр.</p>
<?php else: ?>
  <div class="grid"><?php foreach ($rows as $r) include 'includes/card.php'; ?></div>
<?php endif; ?>

<?php if ($pages > 1): ?>
<nav class="pager" aria-label="Беттер">
  <?php if ($page > 1): ?><a href="<?= e(page_url($page - 1)) ?>">⬅️ Алдыңғы</a><?php endif; ?>
  <?php for ($i = 1; $i <= $pages; $i++): ?>
    <?php if ($i === $page): ?><span class="cur"><?= $i ?></span>
    <?php else: ?><a href="<?= e(page_url($i)) ?>"><?= $i ?></a><?php endif; ?>
  <?php endfor; ?>
  <?php if ($page < $pages): ?><a href="<?= e(page_url($page + 1)) ?>">Келесі ➡️</a><?php endif; ?>
</nav>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>
