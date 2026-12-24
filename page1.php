<?php

/**
 * =====================================================================
 * page1.php - Главная страница "Калькулятор заказа"
 * =====================================================================
 *
 * Как настраивать:
 *   См. массивы $items и $addons ниже. Изменяйте названия, цены,
 *   пути к картинкам. Ключ массива (например, 'ocean_pen') должен
 *   быть уникальным и использоваться как value в radio/checkbox.
 *
 * Зависимости:
 *   - utils/debug.php (настройки вывода ошибок PHP)
 *   - styles/calc.css (стили страницы)
 *   - img/* (изображения товаров)
 */

declare(strict_types=1);

// раскомментировать для вывода ошибок на экран
require_once 'utils/session.php';
require_once 'captcha.php';

// Генерируем капчу при загрузке страницы
$captcha = generateCaptcha();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Страница с капчей</title>
    <link rel="stylesheet" href="styles/calc.css">
</head>
<body>
    <div class="calculator">
      <?php if (isset($_SESSION['error_message'])) : ?>
    <div style="color: red; border: 1px solid red; padding: 10px; margin-bottom: 15px; background: #fff5f5;">
            <?= htmlspecialchars($_SESSION['error_message']) ?>
    </div>
            <?php unset($_SESSION['error_message']); ?>
      <?php endif; ?>
      
        <h1>Страница с капчей</h1>
        <form id="orderForm" action="checkout.php" method="post">

            <!-- CAPTCHA -->
            <h2>5. Проверка: вы не робот?</h2>
            <div class="captcha-block">
                <div class="captcha-question">
                    🤔 Сколько будет: <?= htmlspecialchars($captcha['question']) ?>?
                </div>
                <input
                    type="number"
                    name="captcha"
                    class="captcha-input"
                    placeholder="Введите ответ цифрой"
                    required
                    id="captchaInput"
                >
                <div class="captcha-hint">
                    💡 Введите результат математического выражения цифрой
                </div>
            </div>
        </form>
    </div>

</body>
</html>
