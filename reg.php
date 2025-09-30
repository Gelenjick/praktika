<?php require_once __DIR__.'/inc/header.php'; ?>
<?php
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $pass2 = $_POST['confirm_password'] ?? '';
    if ($name === '' || $email === '' || $pass === '' || $pass2 === '') $errors[] = 'Заполните все поля';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Некорректная почта';
    if ($pass !== $pass2) $errors[] = 'Пароли не совпадают';
    if (empty($errors)) {
        try {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = db()->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
            $stmt->execute([$name, $email, $hash]);
            $_SESSION['user_id'] = (int)db()->lastInsertId();
            header('Location: '.url('profile.php'));
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) $errors[] = 'Пользователь с такой почтой уже существует';
            else $errors[] = 'Ошибка регистрации';
        }
    }
}
?>
<section class="section">
  <div class="auth-wrapper">
    <div class="auth-image"><img src="<?php echo url('assets/images/cat.jpeg'); ?>" alt="Милый питомец"></div>
    <div class="auth-panel">
      <h1 class="form-title">Создать аккаунт</h1>

      <?php if ($errors): ?>
        <div class="section-text" style="color:#b00020; margin-bottom:10px;">
          <?php foreach ($errors as $er) echo '<div>'.htmlspecialchars($er).'</div>'; ?>
        </div>
      <?php endif; ?>

      <form method="post">
        <div class="form-group">
          <label for="name">Имя</label>
          <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($_POST['name'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label for="email">Почта</label>
          <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
        <div class="form-group password-wrapper">
          <label for="password">Пароль</label>
          <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group password-wrapper">
          <label for="confirm_password">Подтвердите пароль</label>
          <input type="password" id="confirm_password" name="confirm_password" required>
        </div>
        <button type="submit" class="primary-btn">Создать аккаунт</button>
      </form>

      <div class="helper-link">Уже есть аккаунт? <a href="<?php echo url('enter.php'); ?>">Войти</a></div>
    </div>
  </div>
</section>
<?php require_once __DIR__.'/inc/footer.php'; ?>
