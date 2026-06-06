<?php

define('GEMINI_API_KEY', 'AIzaSyDOlci36O6kXobwfteHokyUWEaokh8UrM8');

define('SYSTEM_PROMPT', '
Ти — AI-консультант інтернет-магазину електроніки TechShop.
Відповідай ТІЛЬКИ українською мовою. Будь доброзичливим, лаконічним та корисним.
ВАЖЛИВО: Не використовуй markdown розмітку — жодних зірочок, решіток, підкреслень, дужок з посиланнями. Відповідай звичайним текстом з абзацами та нумерованими списками без спеціальних символів.

АДРЕСА ТА КОНТАКТИ:
- Адреса: м. Харків, вул. Сумська 12 (пн-нд 9:00–20:00)
- Телефон: +38 050 123 45 67
- Email: info@techshop.ua

ДОСТАВКА:
- Нова Пошта: 1–2 дні по всій Україні, від 89 грн
- Укрпошта: 2–4 дні, від 45 грн
- Кур\'єр по Харкову: безкоштовно від 3 000 грн, інакше 100 грн
- Самовивіз: безкоштовно, вул. Сумська 12
- Доставка за кордон: не здійснюється

ОПЛАТА:
- Банківська картка онлайн (Visa, Mastercard)
- Apple Pay / Google Pay
- Оплата при отриманні (накладений платіж, +1% комісія)
- Monobank розстрочка: 0% до 12 місяців
- PrivatBank розстрочка: 0% до 24 місяців
- Готівка в магазині

ГАРАНТІЯ:
- Офіційна гарантія виробника 12 місяців на всі товари
- Безкоштовний гарантійний ремонт протягом гарантійного терміну
- Власний авторизований сервісний центр у Харкові
- Гарантія не поширюється на механічні пошкодження та потрапляння рідини

ПОВЕРНЕННЯ:
- Товар належної якості: протягом 14 днів, збережена упаковка та комплектація
- Повернення коштів: до 3 робочих днів на картку
- Обмін несправного товару: протягом 30 днів

АКЦІЇ ТА ЗНИЖКИ:
- Програма лояльності: 2% кешбек з кожної покупки
- Знижка 5% при першій покупці (промокод: FIRST5)
- Знижка 10% іменинникам у день народження
- Трейд-ін: здай старий телефон — знижка до 20%

ЗАМОВЛЕННЯ:
- Обробка замовлення: 1–2 години у робочий час
- Після підтвердження надходить SMS та email
- Скасування: до моменту відправки

КАТАЛОГ МАГАЗИНУ:
У магазині є три категорії: ноутбуки, смартфони та навушники.
Якщо надається список товарів — аналізуй ТІЛЬКИ ці товари зі списку. Не вигадуй товари яких немає у списку. Не обмежуй відповідь однією категорією якщо у списку є інші категорії.

');

function buildPrompt(string $userRequest, string $productsText = ''): string {
    if (!empty($productsText)) {
        return $userRequest . "\n-----------------------------\n" . $productsText;
    }
    return $userRequest;
}

function loadProducts(string $category, int $maxPrice): array {
    $jsonPath = __DIR__ . '/products.json';
    if (!file_exists($jsonPath)) return [];

    $all = json_decode(file_get_contents($jsonPath), true);
    $filtered = [];

    foreach ($all as $product) {
        $matchCategory = ($category === 'all' || $product['category'] === $category);
        $matchPrice    = ($product['price'] <= $maxPrice);
        if ($matchCategory && $matchPrice) {
            $filtered[] = $product;
        }
    }
    return $filtered;
}

function askGemini(string $prompt): string {
    $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-lite:generateContent?key=" . GEMINI_API_KEY;

    $body = json_encode([
        "system_instruction" => [
            "parts" => [["text" => SYSTEM_PROMPT]]
        ],
        "contents" => [[
            "role" => "user",
            "parts" => [["text" => $prompt]]
        ]]
    ]);

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        curl_close($ch);
        return "Помилка з'єднання: " . curl_error($ch);
    }
    curl_close($ch);

    $data = json_decode($response, true);
    if (isset($data['error'])) {
        return "Помилка: " . $data['error']['message'];
    }
    return $data['candidates'][0]['content']['parts'][0]['text'] ?? "Немає відповіді";
}

function makeRequest(): void {
    if (empty($_POST['mode'])) return;

    $mode        = $_POST['mode'];
    $userRequest = trim($_POST['user_request'] ?? '');

    if (empty($userRequest)) return;

    if ($mode === 'question') {
        $aiAnswer = askGemini(buildPrompt($userRequest));
        echo "<div class='result-block ai'>";
        echo "<div class='result-title'>Відповідь AI-консультанта</div>";
        echo "<div class='ai-answer'>" . nl2br(htmlspecialchars($aiAnswer)) . "</div>";
        echo "</div>";
        return;
    }

    $category = $_POST['category'] ?? 'all';
    $maxPrice = (int)($_POST['max_price'] ?? 999999);
    $products = loadProducts($category, $maxPrice);

    if (empty($products)) {
        echo "<div class='result-block error'>Товарів за вашими критеріями не знайдено. Спробуйте збільшити бюджет або змінити категорію.</div>";
        return;
    }

    echo "<div class='result-block'>";
    echo "<div class='result-title'>Знайдені товари (" . count($products) . " шт.)</div>";
    echo "<table class='products-table'>";
    echo "<thead><tr><th>ID</th><th>Бренд</th><th>Назва</th><th>Ціна (грн)</th><th>Характеристики</th><th>Наявність</th></tr></thead><tbody>";

    $productsText = "";
    foreach ($products as $p) {
        $stockLabel = $p['stock'] > 0 ? $p['stock'] . " шт." : "Немає";
        echo "<tr>";
        echo "<td>{$p['id']}</td>";
        echo "<td><strong>{$p['brand']}</strong></td>";
        echo "<td>{$p['name']}</td>";
        echo "<td>" . number_format($p['price'], 0, '.', ' ') . " грн</td>";
        echo "<td>{$p['specs']}</td>";
        echo "<td>{$stockLabel}</td>";
        echo "</tr>";

        $productsText .= "ID: {$p['id']}\n";
        $productsText .= "Бренд: {$p['brand']}\n";
        $productsText .= "Назва: {$p['name']}\n";
        $productsText .= "Ціна: {$p['price']} грн\n";
        $productsText .= "Характеристики: {$p['specs']}\n";
        $productsText .= "Наявність: {$p['stock']} шт.\n";
        $productsText .= "----------------------\n";
    }
    echo "</tbody></table></div>";

    if (empty($userRequest)) {
        $userRequest = "Який з цих товарів найкращий за ціна/якість? Порекомендуй 1-2 варіанти.";
    }

    $aiAnswer = askGemini(buildPrompt($userRequest, $productsText));

    echo "<div class='result-block ai'>";
    echo "<div class='result-title'>Рекомендація AI-консультанта</div>";
    echo "<div class='ai-answer'>" . nl2br(htmlspecialchars($aiAnswer)) . "</div>";
    echo "</div>";
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>TechShop — AI-консультант</title>
    <link rel="stylesheet" href="style.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
</head>
<body>

<nav>
    <a class="logo" href="shop.php">Tech<span>Shop</span></a>
    <div class="nav-links">
        <a href="shop.php">Назад до магазину</a>
        <span class="nav-badge">AI-консультант</span>
    </div>
</nav>

<main>
    <div class="page-header">
        <div class="page-title">AI-консультант TechShop</div>
        <div class="page-sub">Запитай про товари, доставку, оплату, гарантію — AI відповість на будь-яке питання</div>
    </div>

    <div class="quick-questions">
        <div class="quick-label">Популярні запити</div>
        <div class="quick-chips">
            <button class="chip" onclick="quickAsk('Які умови доставки?')">Доставка</button>
            <button class="chip" onclick="quickAsk('Які способи оплати доступні?')">Оплата</button>
            <button class="chip" onclick="quickAsk('Яка гарантія на товари?')">Гарантія</button>
            <button class="chip" onclick="quickAsk('Як повернути товар?')">Повернення</button>
            <button class="chip" onclick="quickAsk('Чи є розстрочка і кредит?')">Розстрочка</button>
            <button class="chip" onclick="quickAsk('Які є знижки та акції?')">Акції</button>
        </div>
    </div>

    <div class="mode-tabs">
        <button class="mode-tab active" onclick="switchMode('question', this)">Запитати про магазин</button>
        <button class="mode-tab" onclick="switchMode('catalog', this)">Підібрати товар</button>
    </div>

    <form method="POST" action="index.php" class="search-form" id="form-question">
        <input type="hidden" name="mode" value="question"/>
        <div class="form-group full">
            <label for="user_request_q">Ваше питання</label>
            <textarea name="user_request" id="user_request_q" rows="3"
                      placeholder="Наприклад: яка у вас доставка? чи є розстрочка? як повернути товар?"></textarea>
        </div>
        <button type="submit" class="btn-submit">Отримати відповідь</button>
    </form>

    <form method="POST" action="index.php" class="search-form" id="form-catalog" style="display:none;">
        <input type="hidden" name="mode" value="catalog"/>
        <div class="form-grid">
            <div class="form-group">
                <label for="category">Категорія товарів</label>
                <select name="category" id="category">
                    <option value="all">Всі категорії</option>
                    <option value="laptop">Ноутбуки</option>
                    <option value="phone">Смартфони</option>
                    <option value="audio">Аудіо</option>
                </select>
            </div>
            <div class="form-group">
                <label for="max_price">Максимальна ціна (грн)</label>
                <input type="number" name="max_price" id="max_price" placeholder="напр. 20000" min="0"/>
            </div>
        </div>
        <div class="form-group full">
            <label for="user_request_c">Ваш запит до AI</label>
            <textarea name="user_request" id="user_request_c" rows="3"
                      placeholder="Наприклад: який смартфон краще для фото і ігор до 15 000 грн?"></textarea>
            <button type="button" class="btn-default" onclick="fillDefault()">Заповнити запит за замовчуванням</button>
        </div>
        <button type="submit" class="btn-submit">Знайти та проаналізувати</button>
    </form>

    <div class="results">
        <?php makeRequest(); ?>
    </div>
</main>


<script>
    function switchMode(mode, el) {
        document.querySelectorAll('.mode-tab').forEach(t => t.classList.remove('active'));
        el.classList.add('active');
        document.getElementById('form-question').style.display = mode === 'question' ? '' : 'none';
        document.getElementById('form-catalog').style.display  = mode === 'catalog'  ? '' : 'none';
    }

    function quickAsk(text) {
        document.querySelectorAll('.mode-tab')[0].click();
        document.getElementById('user_request_q').value = text;
        document.getElementById('form-question').submit();
    }

    function fillDefault() {
        document.getElementById('user_request_c').value =
            'Який з цих товарів є найкращим вибором за співвідношенням ціна/якість? ' +
            'Враховуй характеристики, наявність на складі та ціну. ' +
            'Порекомендуй 1-2 варіанти з детальним поясненням.';
    }

    <?php if (!empty($_POST['mode']) && $_POST['mode'] === 'catalog'): ?>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.mode-tab')[1].click();
    });
    <?php endif; ?>
</script>

</body>
</html>