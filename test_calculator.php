<?php

require_once 'calculator.php';

function runTest($name, $callback) {
    try {
        $callback();
        echo "Тест '{$name}' пройден.\n";
    } catch (Exception $e) {
        echo "Тест '{$name}' провален: " . $e->getMessage() . "\n";
    }
}

runTest('Скидка 10%', function() {
    $result = calculateDiscount(1000, 10);
    if ($result !== 900.0) throw new Exception("Неверный результат. Ожидалось 900, получено {$result}");
});

runTest('Скидка 0% (Граничное значение)', function() {
    $result = calculateDiscount(1000, 0);
    if ($result !== 1000.0) throw new Exception("Неверный результат");
});

runTest('Скидка 100% (Граничное значение)', function() {
    $result = calculateDiscount(1000, 100);
    if ($result !== 0.0) throw new Exception("Неверный результат");
});

runTest('Скидка 150% (Негативный тест)', function() {
    try {
        calculateDiscount(1000, 150);
        throw new Exception("Исключение не было выброшено");
    } catch (InvalidArgumentException $e) {
    }
});

runTest('Скидка -10% (Негативный тест)', function() {
    try {
        calculateDiscount(1000, -10);
        throw new Exception("Исключение не было выброшено");
    } catch (InvalidArgumentException $e) {
    }
});