<?php require_once __DIR__.'/inc/header.php'; ?>
<?php
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    if ($email === '' || $pass === '') $errors[] = 'Заполните все поля';
    if (empty($errors)) {
        $stmt = db()->prepare('SELECT id, password_hash FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $u = $stmt->fetch();
        if ($u && password_verify($pass, $u['password_hash'])) {
            $_SESSION['user_id'] = (int)$u['id'];
            header('Location: '.url('profile.php'));
            exit;
        } else {
            $errors[] = 'Неверная почта или пароль';
        }
    }
}
?>
<section class="section">
  <div class="auth-wrapper">
    <div class="auth-image"><img src="<?php echo url('assets/images/cat.jpeg'); ?>" alt="Питомец"></div>
    <div class="auth-panel">
      <h1 class="form-title">Войти</h1>

      <?php if ($errors): ?>
        <div class="section-text" style="color:#b00020; margin-bottom:10px;">
          <?php foreach ($errors as $er) echo '<div>'.htmlspecialchars($er).'</div>'; ?>
        </div>
      <?php endif; ?>

      <form method="post">
        <div class="form-group">
          <label for="email">Почта</label>
          <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
        <div class="form-group password-wrapper">
          <label for="password">Пароль</label>
          <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="primary-btn">Войти</button>
      </form>

      <div class="helper-link">Нет аккаунта? <a href="<?php echo url('reg.php'); ?>">Создать</a></div>
    </div>
  </div>
</section>
<?php require_once __DIR__.'/inc/footer.php'; ?>
