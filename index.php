<?php
require_once __DIR__.'/../inc/header.php';
require_admin();
?>
<section class="section admin-section">
  <div class="section-header" style="text-align:center;">
    <h1 class="section-title">Админ-панель</h1>
    <p class="section-text">Управляйте пользователями, питомцами, сообщениями и заявками.</p>
  </div>
  <div class="container-narrow">
    <div class="admin-grid">
      <a class="btn admin-tile" href="<?php echo url('admin/users.php'); ?>">Пользователи</a>
      <a class="btn admin-tile" href="<?php echo url('admin/pets.php'); ?>">Питомцы</a>
      <a class="btn admin-tile" href="<?php echo url('admin/messages.php'); ?>">Сообщения</a>
      <a class="btn admin-tile" href="<?php echo url('admin/applications.php'); ?>">Заявки на приют</a>
    </div>
  </div>
</section>
<?php require_once __DIR__.'/../inc/footer.php'; ?>
