<?php require_once __DIR__.'/inc/header.php'; ?>
<?php
$stmt = db()->query('SELECT id, name, description, image_url FROM pets WHERE available = 1 ORDER BY shelter_since ASC LIMIT 2');
$longest = $stmt->fetchAll();
?>
<section class="hero" style="background-image:linear-gradient(rgba(22,24,33,.6), rgba(22,24,33,.6)), url('<?php echo url('assets/images/hero1.png'); ?>');">
  <div class="hero-content">
    <div class="hero-subtitle">
      <div class="hero-line"></div>
      <div>Найдите себе нового друга!</div>
      <div class="hero-line"></div>
    </div>
    <h1 class="hero-title">Спасение питомцев</h1>
  </div>
</section>

<section class="section">
  <div class="section-header">
    <h2 class="section-title">Спасение животных</h2>
    <p class="section-text">
      Мы волонтеры и занимаемся спасением бездомных животных, попавших в трудные жизненные ситуации. Мы — обычные люди.
      У нас нет огромных ресурсов, но есть большое желание помогать животным и находить им дом!
    </p>
  </div>
</section>

<section class="rescue-section">
  <div class="rescue-stories">
    <?php foreach ($longest as $p): ?>
      <div class="rescue-story">
        <div class="story-image"><img src="<?php echo htmlspecialchars($p['image_url'] ?: url('assets/images/cat.jpeg')); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>"></div>
        <div class="story-content">
          <h3 class="story-title"><?php echo htmlspecialchars($p['name']); ?></h3>
          <p class="story-text"><?php echo htmlspecialchars($p['description']); ?></p>
          <?php if (is_logged_in()): ?>
            <a class="btn" href="<?php echo url('adopt.php?pet_id='.(int)$p['id']); ?>">Приютить</a>
          <?php else: ?>
            <a class="btn" href="<?php echo url('enter.php'); ?>">Приютить</a>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php require_once __DIR__.'/inc/footer.php'; ?>
