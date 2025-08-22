<!-- slider-template.php -->
<?php echo $category;?>
<div class="slider-container" id="slider-<?php echo $category; ?>" <?php echo $active ? 'class="slider-container active"' : ''; ?>>
  <div class="product-slider">
    <?php foreach ($items as $item): ?>
      <div class="slide-item">
        <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
        <h4><?php echo htmlspecialchars($item['name']); ?></h4>
        <p><?php echo htmlspecialchars($item['description']); ?></p>
        <div class="price">
          <?php if ($item['old_price'] > $item['new_price']): ?>
            <del><?php echo $item['old_price']; ?> ₽</del>
          <?php endif; ?>
          <strong><?php echo $item['new_price']; ?> ₽</strong>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>