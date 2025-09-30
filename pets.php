<?php
require_once __DIR__.'/../inc/header.php';
require_admin();

$errors=[]; $ok=false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        $name = trim($_POST['name']); $description = trim($_POST['description']);
        $image_url = trim($_POST['image_url']); $available = isset($_POST['available'])?1:0;
        $shelter_since = $_POST['shelter_since'] ?: date('Y-m-d');
        if ($name) {
            $stmt = db()->prepare('INSERT INTO pets (name, description, image_url, available, shelter_since) VALUES (?,?,?,?,?)');
            $stmt->execute([$name, $description, $image_url, $available, $shelter_since]);
            $ok=true;
        } else $errors[]='Название обязательно';
    } elseif ($action==='update') {
        $id=(int)$_POST['id']; $name=trim($_POST['name']); $description=trim($_POST['description']);
        $image_url=trim($_POST['image_url']); $available=isset($_POST['available'])?1:0; $shelter_since=$_POST['shelter_since'] ?: date('Y-m-d');
        if ($name) {
            $stmt=db()->prepare('UPDATE pets SET name=?, description=?, image_url=?, available=?, shelter_since=? WHERE id=?');
            $stmt->execute([$name,$description,$image_url,$available,$shelter_since,$id]); $ok=true;
        } else $errors[]='Название обязательно';
    } elseif ($action==='delete') {
        $id=(int)$_POST['id'];
        $stmt=db()->prepare('DELETE FROM pets WHERE id=?'); $stmt->execute([$id]); $ok=true;
    }
}

$pets = db()->query('SELECT id, name, description, image_url, available, shelter_since, created_at FROM pets ORDER BY created_at DESC')->fetchAll();
?>
<section class="section">
  <div class="section-header">
    <h1 class="section-title">Питомцы</h1>
  </div>
  <div class="container-narrow">
    <?php if ($ok): ?><div class="badge success">Сохранено</div><?php endif; ?>
    <?php if ($errors): ?><div class="badge danger"><?php echo htmlspecialchars(implode('; ',$errors)); ?></div><?php endif; ?>

    <h3 class="section-title" style="font-size:28px;">Добавить</h3>
    <form method="post" class="form" style="margin-bottom:20px;">
      <input type="hidden" name="action" value="create">
      <div class="form-group"><label>Имя</label><input name="name"></div>
      <div class="form-group"><label>Описание</label><textarea name="description"></textarea></div>
      <div class="form-group"><label>URL изображения</label><input name="image_url" placeholder="<?php echo url('assets/images/cat.jpeg'); ?>"></div>
      <div class="form-group"><label>В приюте с</label><input name="shelter_since" type="date"></div>
      <div class="form-group"><label><input type="checkbox" name="available" checked> Доступен</label></div>
      <button class="primary-btn">Добавить</button>
    </form>

    <h3 class="section-title" style="font-size:28px;">Список</h3>
    <table class="table">
      <tr><th>ID</th><th>Имя</th><th>Описание</th><th>Изображение</th><th>Доступен</th><th>В приюте с</th><th>Действия</th></tr>
      <?php foreach ($pets as $p): ?>
        <tr>
          <form method="post">
          <td><?php echo (int)$p['id']; ?><input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>"></td>
          <td><input name="name" value="<?php echo htmlspecialchars($p['name']); ?>"></td>
          <td><input name="description" value="<?php echo htmlspecialchars($p['description']); ?>"></td>
          <td><input name="image_url" value="<?php echo htmlspecialchars($p['image_url']); ?>"></td>
          <td><input type="checkbox" name="available" <?php echo $p['available']?'checked':''; ?>></td>
          <td><input type="date" name="shelter_since" value="<?php echo htmlspecialchars(substr($p['shelter_since'],0,10)); ?>"></td>
          <td>
            <button class="primary-btn" name="action" value="update">Сохранить</button>
            <button class="primary-btn" name="action" value="delete" onclick="return confirm('Удалить?')">Удалить</button>
          </td>
          </form>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</section>
<?php require_once __DIR__.'/../inc/footer.php'; ?>
