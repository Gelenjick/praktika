<?php require_once __DIR__.'/inc/header.php'; ?>
<?php
$errors = []; $ok = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_logged_in()) {
        $errors[] = 'Только авторизованные пользователи могут отправлять сообщения.';
    } else {
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');
        if ($subject === '' || $message === '') $errors[] = 'Заполните все поля';
        if (empty($errors)) {
            $stmt = db()->prepare('INSERT INTO messages (user_id, subject, message) VALUES (?, ?, ?)');
            $stmt->execute([$_SESSION['user_id'], $subject, $message]);
            $ok = True;
        }
    }
}
?>
<section class="section">
  <div class="section-header">
    <h1 class="section-title">Свяжитесь с нами</h1>
    <p class="section-text">Если у вас есть вопросы по усыновлению, волонтёрству или пожертвованиям — напишите нам.</p>
  </div>

  <div class="container-narrow" style="display:grid; grid-template-columns:1fr 1fr; gap:30px;">
    <div>
      <h3 class="section-title" style="font-size:28px;">Контактная информация</h3>
      <div class="section-text" style="margin-top:12px;">
        <p><strong>Адрес:</strong> Город Ступино</p>
        <p><strong>Телефон:</strong> 8 (916) 066-18-31</p>
        <p><strong>Email:</strong> isip_a.s.knyazev@mpt.ru</p>
        <p><strong>Часы работы:</strong> Пн–Сб, 10:00–19:00</p>
      </div>
    </div>
    <div>
      <?php if (!is_logged_in()): ?>
        <p class="section-text" style="margin-bottom:10px;">Чтобы оставить сообщение, пожалуйста, <a class="btn" href="<?php echo url('enter.php'); ?>">войдите</a> или <a class="btn" href="<?php echo url('reg.php'); ?>">зарегистрируйтесь</a>.</p>
      <?php else: ?>
        <?php if ($ok): ?>
          <p class="section-text">Спасибо! Ваше сообщение отправлено.</p>
        <?php else: ?>
          <?php if ($errors): ?>
            <div class="section-text" style="color:#b00020; margin-bottom:10px;">
              <?php foreach ($errors as $er) echo '<div>'.htmlspecialchars($er).'</div>'; ?>
            </div>
          <?php endif; ?>
          <form method="post">
            <div class="form-group">
              <label for="subject">Тема</label>
              <input type="text" id="subject" name="subject" required>
            </div>
            <div class="form-group">
              <label for="message">Сообщение</label>
              <textarea id="message" name="message" required placeholder="Коротко опишите вопрос"></textarea>
            </div>
            <button type="submit" class="primary-btn">Отправить</button>
          </form>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php require_once __DIR__.'/inc/footer.php'; ?>
