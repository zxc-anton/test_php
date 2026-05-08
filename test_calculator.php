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

// 1. Положительный тест
runTest('Скидка 10%', function() {
    $result = calculateDiscount(1000, 10);
    if ($result !== 900.0) throw new Exception("Неверный результат: $result");
});

// 2. Граничное значение: скидка 0%
runTest('Скидка 0%', function() {
    $result = calculateDiscount(500, 0);
    if ($result !== 500.0) throw new Exception("Неверный результат: $result");
});

// 3. Граничное значение: скидка 100%
runTest('Скидка 100%', function() {
    $result = calculateDiscount(300, 100);
    if ($result !== 0.0) throw new Exception("Неверный результат: $result");
});

// 4. Негативный тест: скидка больше 100%
runTest('Скидка 150% (ошибка)', function() {
    calculateDiscount(100, 150);
    throw new Exception("Ожидалось исключение, но его не было");
});

// 5. Негативный тест: отрицательная цена
runTest('Отрицательная цена (ошибка)', function() {
    calculateDiscount(-100, 10);
    throw new Exception("Ожидалось исключение, но его не было");
});