<?php

/**
 * =====================================================================
 * page1.php - Страница с капчей
 * =====================================================================
 *
 * Зависимости:
 *   - styles/calc.css (стили страницы)
 */

declare(strict_types=1);

// Генерируем капчу при загрузке страницы
require_once 'captcha.php';
$captcha = generateCaptcha();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Страница с капчей</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="page">

      <!-- Вывод предупреждения капчи об ошибках -->
      <?php if (isset($_SESSION['error_message'])) : ?>
        <div style="color: red; border: 1px solid red; padding: 10px; margin-bottom: 15px; background: #fff5f5;">
            <?= htmlspecialchars($_SESSION['error_message']) ?>
        </div>
        <?php unset($_SESSION['error_message']); ?>
      <?php endif; ?>
      
        <h1>Страница с капчей</h1>
        <form id="orderForm" action="page2.php" method="post">

            <!-- CAPTCHA -->
            <h2>5. Проверка: вы не робот?</h2>
            <div class="captcha-block">
                <div class="captcha-question" id="captchaQuestion">
                    🤔 Сколько будет: <?= htmlspecialchars($captcha['question']) ?>?
                </div>
                
                <label>
                  <input
                      type="number"
                      name="captcha"
                      class="captcha-input"
                      placeholder="Введите ответ цифрой"
                      required
                      id="captchaInput"
                      aria-labelledby="captchaQuestion"
                  >
                </label>
                <div class="captcha-hint">
                    💡 Введите результат математического выражения цифрой
                </div>
            </div>
        </form>
    </div>

</body>
</html>
