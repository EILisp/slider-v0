$(document).ready(function () {
  // Инициализация всех слайдеров Slick
  $('.product-slider').slick({
    slidesToShow: 3,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 3000,
    dots: true,
    arrows: true,
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          slidesToShow: 2
        }
      },
      {
        breakpoint: 600,
        settings: {
          slidesToShow: 1
        }
      }
      // Можно добавить больше адаптивов
    ]
  });

  // Скрываем все слайдеры, кроме активного
  $('.slider-container').not('.active').hide();

  // Обработчик изменения выпадающего списка
  $('#category-select').on('change', function () {
    const selectedCategory = $(this).val(); // Получаем значение (scuters, maxiscuters и т.д.)
    const $sliderContainer = $('#slider-' + selectedCategory);

    // Скрываем все слайдеры
    $('.slider-container').removeClass('active').hide();

    // Показываем нужный и делаем активным
    $sliderContainer.addClass('active').show();

    // Перезапускаем Slick для текущего слайдера (на случай, если он был скрыт)
    $sliderContainer.find('.product-slider').slick('setPosition');
  });

  // Опционально: при загрузке страницы, если нет активного — активировать первый
  if ($('.slider-container.active').length === 0) {
    $('.slider-container:first').addClass('active').show();
    $('.product-slider:first').slick('setPosition');
  }
});