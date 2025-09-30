<?php
require_once __DIR__.'/auth.php';
$user = current_user();
function active($file){
    return basename($_SERVER['PHP_SELF']) === $file ? 'active' : '';
}
?><!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Приют для животных</title>
  <link rel="stylesheet" href="<?php echo url('assets/styles.css'); ?>">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
  <nav class="nav">
    <div class="nav-container">
      <div class="nav-menu">
        <a href="<?php echo url('index.php'); ?>" class="nav-item <?php echo active('index.php') || active('index.php') ? 'active' : ''; ?>">Главная страница</a>
        <a href="<?php echo url('pets.php'); ?>" class="nav-item <?php echo active('pets.php'); ?>">Взять питомца</a>
        <a href="<?php echo url('savepets.php'); ?>" class="nav-item <?php echo active('savepets.php'); ?>">Спасение питомцев</a>
        <a href="<?php echo url('contacts.php'); ?>" class="nav-item <?php echo active('contacts.php'); ?>">Контакты</a>
        <?php if ($user): ?>
          <a href="<?php echo url('profile.php'); ?>" class="nav-item <?php echo active('profile.php'); ?>">Личный кабинет</a>
          <a href="<?php echo url('logout.php'); ?>" class="nav-item">Выйти</a>
          <?php if ((int)$user['is_admin'] === 1): ?>
            <a href="<?php echo url('admin/index.php'); ?>" class="nav-item <?php echo active('index.php') && strpos($_SERVER['PHP_SELF'], '/admin/') !== false ? 'active' : ''; ?>">Админка</a>
          <?php endif; ?>
        <?php else: ?>
          <a href="<?php echo url('enter.php'); ?>" class="nav-item <?php echo active('enter.php'); ?>">Личный кабинет</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>
