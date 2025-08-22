<?php
// Загружаем JSON
$json = file_get_contents('data.json');
$data = json_decode($json, true);

// Проверка на ошибки JSON
if (json_last_error() !== JSON_ERROR_NONE) {
    die('Ошибка в JSON: ' . json_last_error_msg());
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Слайдеры техники</title>

  <!-- Slick CSS -->
  <link rel="stylesheet" href="assets/slick/slick.css">
  <link rel="stylesheet" href="assets/slick/slick-theme.css">

  <!-- jQuery -->
  <script src="assets/js/jquery.min.js"></script>

  <!-- Slick JS -->
  <script src="assets/js/slick.min.js"></script>

  <!-- Custom JS -->
  <script src="assets/js/script.js" defer></script>

  <!-- Custom CSS -->
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php
if (file_exists('slider-template.php')) {
    echo "<h2> slider-template.php найден </h2>";
} else {
    echo "<h2> ОШИБКА: slider-template.php НЕ найден в текущей папке </h2>";
}
?>


  <h1>Выберите категорию</h1>

  <!-- Выпадающий список -->
  <select id="category-select">
    <?php foreach ($data as $key => $items): ?>
      <option value="<?php echo $key; ?>">
        <?php echo ucfirst($key); ?>
      </option>
    <?php endforeach; ?>
  </select>

  <!-- Контейнер для всех слайдеров -->
  <div class="sliders-wrapper">
    <?php 
    $first = true;
    foreach ($data as $category => $items): ?>
    <?php $active ? 'class="slider-container active"' : ''; ?>
      <?php 
      // include 'slider-template.php'; 
      echo <<<END
<!-- slider-template.php -->
<h2>{$category}</h2>
<div style="display: block; border: solid 1px #09f;" class="slider-container {$active}" id="slider-{$category}" >
  <div class="product-slider">
    
  </div>
</div>
\n
END;
      ?>
      <?php $first = false; ?>
    <?php endforeach; ?>
  </div>

</body>
</html>