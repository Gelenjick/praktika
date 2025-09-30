<?php
require_once __DIR__.'/../inc/header.php';
require_admin();

$errors=[]; $ok=false;
if ($_SERVER['REQUEST_METHOD']==='POST'){
    $id=(int)$_POST['id']; $status=$_POST['status'] ?? 'new';
    $stmt=db()->prepare('UPDATE adoptions SET status=? WHERE id=?'); $stmt->execute([$status,$id]); $ok=true;
}
$apps = db()->query('SELECT a.id, a.user_id, a.pet_id, a.phone, a.address, a.comment, a.status, a.created_at, u.name as user_name, u.email, p.name as pet_name
  FROM adoptions a
  LEFT JOIN users u ON u.id=a.user_id
  LEFT JOIN pets p ON p.id=a.pet_id
  ORDER BY a.created_at DESC')->fetchAll();
?>
<section class="section">
  <div class="section-header">
    <h1 class="section-title">Заявки на приют</h1>
  </div>
  <div class="container-narrow">
    <?php if ($ok): ?><div class="badge success">Сохранено</div><?php endif; ?>
    <table class="table">
      <tr><th>ID</th><th>Пользователь</th><th>Питомец</th><th>Контакты</th><th>Комментарий</th><th>Статус</th><th>Дата</th><th>Действие</th></tr>
      <?php foreach ($apps as $a): ?>
        <tr>
          <td>#<?php echo (int)$a['id']; ?></td>
          <td><?php echo htmlspecialchars($a['user_name']).'<br>'.htmlspecialchars($a['email']); ?></td>
          <td><?php echo htmlspecialchars($a['pet_name'] ?: ('ID '.$a['pet_id'])); ?></td>
          <td><?php echo htmlspecialchars($a['phone']).'<br>'.htmlspecialchars($a['address']); ?></td>
          <td><?php echo nl2br(htmlspecialchars($a['comment'])); ?></td>
          <td><span class="badge <?php echo $a['status']==='approved'?'success':($a['status']==='rejected'?'danger':'warn'); ?>"><?php echo htmlspecialchars($a['status']); ?></span></td>
          <td><?php echo htmlspecialchars($a['created_at']); ?></td>
          <td>
            <form method="post" style="display:flex; gap:6px;">
              <input type="hidden" name="id" value="<?php echo (int)$a['id']; ?>">
              <select name="status">
                <option value="new" <?php echo $a['status']==='new'?'selected':''; ?>>new</option>
                <option value="approved" <?php echo $a['status']==='approved'?'selected':''; ?>>approved</option>
                <option value="rejected" <?php echo $a['status']==='rejected'?'selected':''; ?>>rejected</option>
              </select>
              <button class="primary-btn">OK</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</section>
<?php require_once __DIR__.'/../inc/footer.php'; ?>
