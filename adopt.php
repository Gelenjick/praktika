<?php
require_once __DIR__.'/inc/header.php';
require_login();

$pet_id = isset($_GET['pet_id']) ? (int)$_GET['pet_id'] : 0;
$pet = null;
if ($pet_id) {
    $stmt = db()->prepare('SELECT id, name FROM pets WHERE id = ? AND available = 1');
    $stmt->execute([$pet_id]);
    $pet = $stmt->fetch();
}

$errors = [];
$done = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pet_id = (int)($_POST['pet_id'] ?? 0);
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $comment = trim($_POST['comment'] ?? '');
    if (!$pet_id) $errors[] = 'Не указан питомец';
    if ($phone === '' || $address === '') $errors[] = 'Укажите телефон и адрес';
    if (empty($errors)) {
        $stmt = db()->prepare('INSERT INTO adoptions (user_id, pet_id, phone, address, comment, status) VALUES (?, ?, ?, ?, ?, "new")');
        $stmt->execute([$_SESSION['user_id'], $pet_id, $phone, $address, $comment]);
        $done = true;
    }
}
?>
<section class="section">
  <div class="section-header">
    <h1 class="section-title">Заявка на приют</h1>
    <p class="section-text">Заполните данные, чтобы подать заявку на приют питомца.</p>
  </div>
  <div class="container-narrow">
    <?php if ($done): ?>
      <p class="section-text">Заявка отправлена! Статус можно отслеживать в личном кабинете.</p>
      <p><a class="btn" href="<?php echo url('profile.php'); ?>">В личный кабинет</a></p>
    <?php else: ?>
      <?php if ($errors): ?>
        <div class="section-text" style="color:#b00020; margin-bottom:10px;">
          <?php foreach ($errors as $er) echo '<div>'.htmlspecialchars($er).'</div>'; ?>
        </div>
      <?php endif; ?>
      <form method="post">
        <input type="hidden" name="pet_id" value="<?php echo (int)$pet_id; ?>">
        <div class="form-group">
          <label>Питомец</label>
          <input type="text" value="<?php echo htmlspecialchars($pet['name'] ?? ('ID '.$pet_id)); ?>" disabled>
        </div>
        <div class="form-group">
          <label for="phone">Телефон</label>
          <input type="text" id="phone" name="phone" required>
        </div>
        <div class="form-group">
          <label for="address">Адрес</label>
          <input type="text" id="address" name="address" required>
        </div>
        <div class="form-group">
          <label for="comment">Комментарий</label>
          <textarea id="comment" name="comment" placeholder="Пару слов о вас"></textarea>
        </div>
        <button type="submit" class="primary-btn">Отправить</button>
      </form>
    <?php endif; ?>
  </div>
</section>
<?php require_once __DIR__.'/inc/footer.php'; ?>
