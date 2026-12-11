<?php
function test_symbs($text)
{
    $lettersAndSymbols = mb_str_split(mb_strtolower($text, 'UTF-8'), 1, 'UTF-8');
    return array_count_values($lettersAndSymbols);
}

function test_it($text)
{
    $lower = preg_match_all('/\p{Ll}/u', $text);
    $upper = preg_match_all('/\p{Lu}/u', $text);

    preg_match_all('/\p{L}+/u', mb_strtolower($text, 'UTF-8'), $matches);
    $words = array_count_values($matches[0]);

    $alphabetOrder = ['е' => 'е0', 'ё' => 'е1'];
    uksort($words, function ($a, $b) use ($alphabetOrder) {
        return strcmp(strtr($a, $alphabetOrder), strtr($b, $alphabetOrder));
    });

    $counts = [
        'Символы (включая пробелы)' => mb_strlen($text, 'UTF-8'),
        'Буквы' => preg_match_all('/\p{L}/u', $text),
        'Строчные буквы' => $lower,
        'Заглавные буквы' => $upper,
        'Знаки препинания' => preg_match_all('/\p{P}/u', $text),
        'Цифры' => preg_match_all('/\p{Nd}/u', $text),
        'Слова' => count($matches[0])
    ];
    return [$counts, test_symbs($text), $words];
}

$text = $_POST['data'] ?? '';
$text = str_replace(["\r\n", "\r"], "\n", $text);
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Лабораторная работа № 10 — Щелочок Максим, группа 251-361</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <img src="logo.png" alt="Московский Политех" width="180">
        <div>
            <h1>Лабораторная работа № 10</h1>
            <p>Щелочок Максим, группа 251-361</p>
        </div>
    </header>
    <main>
        <h2>Результат анализа</h2>
        <?php if ($text === ''): ?>
            <p>Нет текста для анализа</p>
        <?php else: ?>
            <p class="source"><?= htmlspecialchars($text, ENT_QUOTES, 'UTF-8') ?></p>
            <?php [$counts, $symbols, $words] = test_it($text); ?>
            <table>
                <caption>Информация о тексте</caption>
                <tr><th>Показатель</th><th>Количество</th></tr>
                <?php foreach ($counts as $label => $count): ?>
                    <tr><td><?= $label ?></td><td><?= $count ?></td></tr>
                <?php endforeach; ?>
            </table>
            <table>
                <caption>Вхождения символов</caption>
                <tr><th>Символ</th><th>Количество</th></tr>
                <?php $names = [' ' => 'Пробел', "\n" => 'Перенос строки', "\t" => 'Табуляция']; ?>
                <?php foreach ($symbols as $symbol => $count): ?>
                    <tr><td><?= htmlspecialchars($names[$symbol] ?? (string)$symbol, ENT_QUOTES, 'UTF-8') ?></td><td><?= $count ?></td></tr>
                <?php endforeach; ?>
            </table>
            <table>
                <caption>Слова по алфавиту</caption>
                <tr><th>Слово</th><th>Количество</th></tr>
                <?php foreach ($words as $word => $count): ?>
                    <tr><td><?= htmlspecialchars($word, ENT_QUOTES, 'UTF-8') ?></td><td><?= $count ?></td></tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
        <a class="button" href="index.html">Другой анализ</a>
    </main>
    <footer>Анализ текста</footer>
</body>
</html>
