<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Лабораторна робота №1</title>
</head>
<body>
<pre>
<?php
// ПУНКТ 1. Базовий PHP-скрипт

// виводимо текст на екран
echo "Hello, World!\n";

// порожній рядок, щоб вивід не зливався
echo "\n";


// ПУНКТ 2. Змінні та типи даних

// створюємо чотири змінні різних типів
$stringVar = "Привіт, PHP";   // рядок
$intVar    = 42;              // ціле число
$floatVar  = 3.14;            // дробове число
$boolVar   = true;            // true/false

// виводимо значення через echo
echo "Рядок: $stringVar\n";
echo "Ціле число: $intVar\n";
echo "Дробове число: $floatVar\n";
// просто echo true покаже 1, тому пишемо через умову, щоб було видно true/false
echo "Булеве значення: " . ($boolVar ? 'true' : 'false') . "\n\n";

// var_dump показує тип і значення
var_dump($stringVar);
var_dump($intVar);
var_dump($floatVar);
var_dump($boolVar);
echo "\n";


// ПУНКТ 3. Конкатенація рядків

// дві змінні з текстом
$firstString  = "Hello";
$secondString = "PHP";

// крапка склеює рядки докупи
$result = $firstString . " " . $secondString . "!";
echo $result . "\n\n";


// ПУНКТ 4. Умовні конструкції (парне / непарне)

// число, яке будемо перевіряти
$number = 7;

// якщо остача від ділення на 2 дорівнює 0, то число парне
if ($number % 2 === 0) {
    echo "Число $number — парне\n\n";
} else {
    echo "Число $number — непарне\n\n";
}


// ПУНКТ 5. Цикли

// цикл for рахує від 1 до 10
echo "Цикл for (1 -> 10): ";
for ($i = 1; $i <= 10; $i++) {
    echo $i . " ";
}
echo "\n";

// цикл while рахує від 10 до 1
echo "Цикл while (10 -> 1): ";
$j = 10;
while ($j >= 1) {
    echo $j . " ";
    $j--; // зменшуємо на 1, щоб цикл колись закінчився
}
echo "\n\n";


// ПУНКТ 6. Масиви

// масив з даними про студента (ключ => значення)
$student = [
    "name"      => "Маргарита",
    "surname"   => "Смолоусова",
    "age"       => 19,
    "specialty" => "Комп'ютерні науки",
];

// проходимо по масиву і виводимо кожен елемент
foreach ($student as $key => $value) {
    echo "$key: $value\n";
}
echo "\n";

// додаємо новий елемент — середній бал
$student["average_grade"] = 90.5;

// виводимо масив ще раз, вже з середнім балом
echo "Оновлений масив:\n";
print_r($student);
?>
</pre>
</body>
</html>
