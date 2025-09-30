<?php
require_once __DIR__.'/../inc/header.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id=(int)$_POST['id'];
    $stmt=db()->prepare('DELETE FROM messages WHERE id=?'); $stmt->execute([$id]);
}

$messages = db()->query('SELECT m.id, m.subject, m.message, m.created_at, u.name, u.email FROM messages m LEFT JOIN users u ON u.id=m.user_id ORDER BY m.created_at DESC')->fetchAll();
?>
<section class="section">
  <div class="section-header">
    <h1 class="section-title">Сообщения</h1>
  </div>
  <div class="container-narrow">
    <table class="table">
      <tr><th>ID</th><th>Пользователь</th><th>Почта</th><th>Тема</th><th>Сообщение</th><th>Дата</th><th></th></tr>
      <?php foreach ($messages as $m): ?>
        <tr>
          <td><?php echo (int)$m['id']; ?></td>
          <td><?php echo htmlspecialchars($m['name']); ?></td>
          <td><?php echo htmlspecialchars($m['email']); ?></td>
          <td><?php echo htmlspecialchars($m['subject']); ?></td>
          <td><?php echo nl2br(htmlspecialchars($m['message'])); ?></td>
          <td><?php echo htmlspecialchars($m['created_at']); ?></td>
          <td>
            <form method="post">
              <input type="hidden" name="id" value="<?php echo (int)$m['id']; ?>">
              <button class="primary-btn" name="action" value="delete" onclick="return confirm('Удалить сообщение?')">Удалить</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</section>
<?php require_once __DIR__.'/../inc/footer.php'; ?>
