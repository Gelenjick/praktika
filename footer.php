<?php
?>
  <footer class="footer">
    <div class="footer-container">
      <div class="footer-section">
        <h3>Контакты</h3>
        <div class="footer-links">
          <p>Город Ступино</p>
          <p>Телефон: 9160661831</p>
          <p>isip_a.s.knyazev@mpt.ru</p>
        </div>
      </div>
      <div class="footer-section">
        <h3>Ссылки</h3>
        <div class="footer-links">
          <a href="<?php echo url('index.php'); ?>">Главная страница</a>
          <a href="<?php echo url('pets.php'); ?>">Взять питомца</a>
          <a href="<?php echo url('savepets.php'); ?>">Спасение питомцев</a>
          <?php if (is_logged_in()): ?>
            <a href="<?php echo url('profile.php'); ?>">Личный кабинет</a>
          <?php else: ?>
            <a href="<?php echo url('enter.php'); ?>">Личный кабинет</a>
          <?php endif; ?>
        </div>
      </div>
      <div class="footer-section">
        <h3>Поддержка</h3>
        <div class="footer-links">
          <a href="#">Пожертвования</a>
          <a href="#">Волонтёрство</a>
          <a href="#">Фонд</a>
        </div>
      </div>
    </div>
  </footer>
</body>
</html>
