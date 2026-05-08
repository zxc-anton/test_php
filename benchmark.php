<?php

function findPrimesNaive(int $n) {
    $primes = [];
    for ($i = 2; $i <= $n; $i++) {
        $isPrime = true;
        for ($j = 2; $j < $i; $j++) {
            if ($i % $j == 0) {
                $isPrime = false;
                break;
            }
        }
        if ($isPrime) $primes[] = $i;
    }
    return $primes;
}


function findPrimesOptimized(int $n) {
    $sieve = array_fill(0, $n + 1, true);
    $sieve[0] = $sieve[1] = false;
    for ($i = 2; $i * $i <= $n; $i++) {
        if ($sieve[$i]) {
            for ($j = $i * $i; $j <= $n; $j += $i) {
                $sieve[$j] = false;
            }
        }
    }
    $primes = [];
    for ($i = 2; $i <= $n; $i++) {
        if ($sieve[$i]) $primes[] = $i;
    }
    return $primes;
}

function benchmark(string $funcName, callable $callback, int $iterations = 10, int $n = 10000) {
    $totalTime = 0;
    for ($i = 0; $i < $iterations; $i++) {
        $start = microtime(true);
        $callback($n);
        $end = microtime(true);
        $totalTime += ($end - $start);
    }
    $avgTime = $totalTime / $iterations;
    echo "$funcName: среднее время = " . round($avgTime * 1000, 4) . " мс\n";
    return $avgTime;
}

echo "=== Бенчмарк поиска простых чисел до 10000 ===\n";
$timeNaive = benchmark("Наивный алгоритм", "findPrimesNaive", 10, 10000);
$timeOptimized = benchmark("Решето Эратосфена", "findPrimesOptimized", 10, 10000);

$speedup = $timeNaive / $timeOptimized;
echo "\n📊 Коэффициент ускорения: " . round($speedup, 2) . "x\n";
echo "✅ Вывод: Решето Эратосфена быстрее в " . round($speedup, 1) . " раз(а).\n";