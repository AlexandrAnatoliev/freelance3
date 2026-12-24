<?php

/**
 * =====================================================================
 * calc.php - Главная страница "Калькулятор заказа"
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
    <title>Калькулятор заказа</title>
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
      
        <h1>Калькулятор услуг</h1>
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

    <!-- Передаём цены аддонов, зависящие от тиража -->
<script>
const addonPrices = <?= json_encode($addon_prices, JSON_UNESCAPED_UNICODE) ?>;
</script>

<script>
// Получить цену аддона для заданного количества по логике из invoice.php
function getAddonPrice(addonKey, quantity) {
    if (!addonPrices[addonKey]) return 0;
    const tiers = addonPrices[addonKey];
    let price = tiers.price1.value; // значение по умолчанию
    for (const tierKey in tiers) {
        const tier = tiers[tierKey];
        price = tier.value;
        if (tier.circulation > quantity) break;
    }
    return price;
}

// Обновить отображаемую цену в карточках всех аддонов
function updateAddonPricesDisplay() {
    const qty = parseInt(document.getElementById('quantity').value) || 50;
    const addonCards = document.querySelectorAll('.checkbox-group .card');
    addonCards.forEach(card => {
        const checkbox = card.querySelector('input[type="checkbox"]');
        if (!checkbox) return;
        const addonKey = checkbox.value;
        const price = getAddonPrice(addonKey, qty);
        const priceSpan = card.querySelector('.price');
        if (priceSpan) {
            priceSpan.textContent = '+' + new Intl.NumberFormat('ru-RU').format(price) + ' ₽';
        }
    });
}

// Обновление списка выбранных позиций с динамическими ценами
function updateSelectedItems() {
    const selectedItems = [];
    const qty = parseInt(document.getElementById('quantity').value) || 50;

    // Выбранный тариф
    const itemRadio = document.querySelector('input[name="itemName"]:checked');
    if (itemRadio) {
        selectedItems.push({
            name: itemRadio.dataset.name,
            price: parseFloat(itemRadio.dataset.price) || 0
        });
    }

    // Выбранные аддоны
    const checkedAddons = document.querySelectorAll('input[name="addons[]"]:checked');
    checkedAddons.forEach(cb => {
        const addonKey = cb.value;
        const price = getAddonPrice(addonKey, qty);
        selectedItems.push({
            name: cb.dataset.name,
            price: price
        });
    });

    const selectedList = document.getElementById('selectedList');
    if (selectedItems.length === 0) {
        selectedList.innerHTML = '<li class="empty-selection">Ничего не выбрано</li>';
    } else {
        selectedList.innerHTML = selectedItems.map(item =>
            `<li>
                <span class="item-name">${item.name}</span>
                <span class="item-price">${new Intl.NumberFormat('ru-RU').format(item.price)} руб.</span>
            </li>`
        ).join('');
    }
}

// Расчёт итоговой суммы с учётом динамических цен аддонов
function calculateTotal() {
    let total = 0;
    const qty = parseInt(document.getElementById('quantity').value) || 50;

    // Тариф
    const itemRadio = document.querySelector('input[name="itemName"]:checked');
    if (itemRadio) {
        total += (parseFloat(itemRadio.dataset.price) || 0) * qty;
    }

    // Аддоны
    const checkedAddons = document.querySelectorAll('input[name="addons[]"]:checked');
    checkedAddons.forEach(cb => {
        const addonKey = cb.value;
        const unitPrice = getAddonPrice(addonKey, qty);
        total += unitPrice * qty;
    });

    document.getElementById('totalPrice').textContent = new Intl.NumberFormat('ru-RU').format(total);
}

function updateQuantityWarning() {
    const qty = parseInt(document.getElementById('quantity').value) || 0;
    const hasAddons = document.querySelectorAll('input[name="addons[]"]:checked').length > 0;
    const warning = document.getElementById('quantityWarning');
    if (warning) {
        warning.style.display = (hasAddons && qty === 0) ? 'block' : 'none';
    }
}

// Обработчики событий
const form      = document.getElementById('orderForm');
const qtySelect = document.getElementById('quantity');

form.addEventListener('change', function(e) {
    // При изменении любого radio/checkbox обновляем список, цены и итог
    updateSelectedItems();
    calculateTotal();
    // Если изменилось количество, обновим отображаемые цены аддонов
    if (e.target && e.target.id === 'quantity') {
        updateAddonPricesDisplay();
    }
    // Проверка количества
    updateQuantityWarning();
});

qtySelect.addEventListener('change', function() {
    updateAddonPricesDisplay();
    updateSelectedItems();
    calculateTotal();
    // Проверка количества
    updateQuantityWarning();
});

// Инициализация при загрузке
window.addEventListener('DOMContentLoaded', function() {
    updateAddonPricesDisplay();
    updateSelectedItems();
    calculateTotal();
    // Проверка количества
    updateQuantityWarning();
});

form.addEventListener('submit', function(e) {
    // --- Валидация Email ---
    const emailInput = form.querySelector('input[name="customer_email"]');
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(emailInput.value.trim())) {
        e.preventDefault();
        emailInput.classList.add('error');
        alert('Введите корректный Email адрес.');
        emailInput.focus();
        return false;
    }
    emailInput.classList.remove('error');

    // --- Валидация Телефона ---
    const phoneInput = form.querySelector('input[name="customer_phone"]');
    const phoneDigits = phoneInput.value.replace(/\D/g, '');
    if (phoneDigits.length < 10) {
        e.preventDefault();
        phoneInput.classList.add('error');
        alert('Номер телефона должен содержать не менее 10 цифр.');
        phoneInput.focus();
        return false;
    }
    phoneInput.classList.remove('error');

    // --- Проверка капчи
    const captchaInput = document.getElementById('captchaInput');
    const captchaValue = parseInt(captchaInput.value);

    if (isNaN(captchaValue)) {
        e.preventDefault();
        captchaInput.classList.add('error');
        alert('Пожалуйста, введите ответ на проверочный вопрос цифрой');
        captchaInput.focus();
        return false;
    }

    captchaInput.classList.remove('error');
});
</script>
</body>
</html>
