<?php /* $d — деректер, $errors — қателер, $btn — батырма мәтіні */ ?>
<?php if (!empty($errors)): ?>
  <div class="flash err"><?php foreach ($errors as $er) echo '• ' . e($er) . '<br>'; ?></div>
<?php endif; ?>
<form method="post" class="form">
  <?= csrf_field() ?>
  <label>🏷️ Атауы <input name="title" maxlength="100" required value="<?= e($d['title']) ?>"></label>
  <label>📂 Категория
    <select name="category_id" required>
      <option value="">— таңдаңыз —</option>
      <?php foreach (categories() as $c): ?>
        <option value="<?= $c['id'] ?>" <?= (int)$d['category_id'] === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['emoji'] . ' ' . $c['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>😋 Эмодзи
    <select name="emoji">
      <?php foreach (EMOJIS as $em): ?><option <?= $d['emoji'] === $em ? 'selected' : '' ?>><?= $em ?></option><?php endforeach; ?>
    </select>
  </label>
  <label>⏱️ Дайындау уақыты (минут) <input type="number" name="cook_time" min="1" max="1440" required value="<?= e($d['cook_time']) ?>"></label>
  <label>💬 Қысқаша сипаттама <input name="description" maxlength="255" value="<?= e($d['description']) ?>"></label>
  <label>🧂 Құрамы (әр жолға бір өнім) <textarea name="ingredients" rows="6" required><?= e($d['ingredients']) ?></textarea></label>
  <label>👨‍🍳 Дайындау әдісі <textarea name="instructions" rows="8" required><?= e($d['instructions']) ?></textarea></label>
  <button class="btn"><?= e($btn) ?></button>
</form>
