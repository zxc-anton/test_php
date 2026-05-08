<?php
function calculateDiscount(int $price, int $percent) {
    if (!is_numeric($price) || !is_numeric($percent)) {
        throw new InvalidArgumentException("Аргументы должны быть числами");
    }
    if ($percent < 0 || $percent > 100) {
        throw new InvalidArgumentException("Скидка должна быть от 0 до 100%");
    }
    if ($price < 0) {
        throw new InvalidArgumentException("Цена не может быть отрицательной");
    }
    
    return $price - ($price * $percent / 100);
}