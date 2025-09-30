<?php
require_once __DIR__.'/../inc/header.php';
require_admin();

$errors=[]; $ok=false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        $name = trim($_POST['name']); $email = trim($_POST['email']);
        $pass = $_POST['password'] ?? ''; $is_admin = isset($_POST['is_admin']) ? 1 : 0;
        if ($name && $email && $pass) {
            try{
                $stmt = db()->prepare('INSERT INTO users (name, email, password_hash, is_admin) VALUES (?,?,?,?)');
                $stmt->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT), $is_admin]);
                $ok=true;
            }catch(PDOException $e){ $errors[]='Ошибка: возможно, email уже используется.'; }
        } else $errors[]='Заполните все поля';
    } elseif ($action==='update') {
        $id=(int)$_POST['id']; $name=trim($_POST['name']); $email=trim($_POST['email']);
        $is_admin=isset($_POST['is_admin'])?1:0;
        if ($name && $email) {
            $q='UPDATE users SET name=?, email=?, is_admin=? WHERE id=?';
            $stmt=db()->prepare($q); $stmt->execute([$name,$email,$is_admin,$id]); $ok=true;
        } else $errors[]='Заполните все поля';
    } elseif ($action==='delete') {
        $id=(int)$_POST['id'];
        $stmt=db()->prepare('DELETE FROM users WHERE id=?'); $stmt->execute([$id]); $ok=true;
    }
}

$users = db()->query('SELECT id, name, email, is_admin, created_at FROM users ORDER BY created_at DESC')->fetchAll();
?>
<section class="section">
  <div class="section-header">
    <h1 class="section-title">Пользователи</h1>
  </div>
  <div class="container-narrow">
    <?php if ($ok): ?><div class="badge success">Сохранено</div><?php endif; ?>
    <?php if ($errors): ?><div class="badge danger"><?php echo htmlspecialchars(implode('; ',$errors)); ?></div><?php endif; ?>

    <h3 class="section-title" style="font-size:28px;">Создать</h3>
    <form method="post" class="form" style="margin-bottom:20px;">
      <input type="hidden" name="action" value="create">
      <div class="form-group"><label>Имя</label><input name="name"></div>
      <div class="form-group"><label>Почта</label><input name="email" type="email"></div>
      <div class="form-group"><label>Пароль</label><input name="password" type="password"></div>
      <div class="form-group"><label><input type="checkbox" name="is_admin"> Админ</label></div>
      <button class="primary-btn">Добавить</button>
    </form>

    <h3 class="section-title" style="font-size:28px;">Список</h3>
    <table class="table">
      <tr><th>ID</th><th>Имя</th><th>Почта</th><th>Админ</th><th>Создан</th><th>Действия</th></tr>
      <?php foreach ($users as $u): ?>
        <tr>
          <form method="post">
          <td><?php echo (int)$u['id']; ?><input type="hidden" name="id" value="<?php echo (int)$u['id']; ?>"></td>
          <td><input name="name" value="<?php echo htmlspecialchars($u['name']); ?>"></td>
          <td><input name="email" type="email" value="<?php echo htmlspecialchars($u['email']); ?>"></td>
          <td><input type="checkbox" name="is_admin" <?php echo $u['is_admin']?'checked':''; ?>></td>
          <td><?php echo htmlspecialchars($u['created_at']); ?></td>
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
