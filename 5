<footer>
            <p>Авторка: <strong>*Бордун Вікторія | 2КН-25б*</strong></p>
        </footer>
    </div> <script>
        function toggleScale(id) {
            var el = document.getElementById(id);
            el.style.display = (el.style.display === 'block') ? 'none' : 'block';
        }
        function toggleOther(show) {
            var input = document.getElementById('otherInput');
            input.style.display = show ? 'block' : 'none';
            input.required = show;
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    <script>
        particlesJS('particles-js', {
          "particles": {
            "number": { "value": 60, "density": { "enable": true, "value_area": 1000 } },
            "color": { "value": "#cccccc" }, 
            "shape": { "type": "circle" }, 
            "opacity": { "value": 0.4, "random": false },
            "size": { "value": 3, "random": true },
            "line_linked": { "enable": true, "distance": 150, "color": "#ffffff", "opacity": 0.3, "width": 1 }, 
            "move": { "enable": true, "speed": 1.5, "direction": "none", "random": false, "out_mode": "out" } 
          },
          "interactivity": {
            "detect_on": "canvas",
            "events": { "onhover": { "enable": true, "mode": "grab" }, "onclick": { "enable": true, "mode": "push" } }
          }
        });
    </script>
    <script>
$(document).ready(function() {
    $('form').on('submit', function(e) {
        e.preventDefault(); // Запобігаємо стандартній відправці

        // Збираємо дані форми
        var formData = $(this).serialize();

        // Блокуємо кнопку, щоб уникнути повторних відправок
        $('button[type="submit"]').prop('disabled', true).text('Відправляється...');

        $.ajax({
            url: 'index.php', // Той самий файл для обробки
            type: 'POST',
            data: formData,
            dataType: 'json', // Очікуємо JSON відповідь
            success: function(response) {
                if (response.success) {
                    // Показуємо повідомлення про успіх
                    $('#ajaxResponse')
                        .html('<div class="success-box"><h2>✅ Відправлено!</h2><p>' + response.message + '</p><p>Час заповнення: <strong>' + response.time + '</strong></p><a href="index.php">Повернутися назад</a></div>')
                        .show();
                    $('form').hide(); // Ховаємо форму
                } else {
                    // Показуємо помилки
                    var errors = '<div class="error-box">';
                    $.each(response.errors, function(index, error) {
                        errors += '<p>⚠️ ' + error + '</p>';
                    });
                    errors += '</div>';
                    $('#ajaxResponse').html(errors).show();
                }
            },
            error: function() {
                alert('Помилка сервера. Спробуйте ще раз.');
            },
            complete: function() {
                $('button[type="submit"]').prop('disabled', false).text('Надіслати відповідь');
            }
        });
    });
});
</script>
</body>
</html>