<?php
require_once __DIR__.'/inc/header.php';
require_login();
$user = current_user();

$stmt = db()->prepare('SELECT a.id, a.pet_id, a.status, a.created_at, p.name AS pet_name FROM adoptions a LEFT JOIN pets p ON p.id = a.pet_id WHERE a.user_id = ? ORDER BY a.created_at DESC');
$stmt->execute([$user['id']]);
$my_apps = $stmt->fetchAll();
?>
<section class="section">
  <div class="section-header">
    <h1 class="section-title">Личный кабинет</h1>
    <p class="section-text">Добро пожаловать, <?php echo htmlspecialchars($user['name']); ?>!</p>
  </div>

  <div class="container-narrow">
    <h3 class="section-title" style="font-size:28px;">Мои заявки на приют</h3>
    <table class="table">
      <tr><th>ID</th><th>Питомец</th><th>Статус</th><th>Дата</th></tr>
      <?php foreach ($my_apps as $row): ?>
        <tr>
          <td>#<?php echo (int)$row['id']; ?></td>
          <td><?php echo htmlspecialchars($row['pet_name'] ?: ('ID '.$row['pet_id'])); ?></td>
          <td><span class="badge <?php echo $row['status']==='approved'?'success':($row['status']==='rejected'?'danger':'warn'); ?>"><?php echo htmlspecialchars($row['status']); ?></span></td>
          <td><?php echo htmlspecialchars($row['created_at']); ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</section>
<?php require_once __DIR__.'/inc/footer.php'; ?>
