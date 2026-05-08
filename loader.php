<?php

function runLoadTest(string $url, int $requestsCount, $sl=false) {
    $totalTime = 0;
    $errors = 0;
    $times = [];

    for ($i = 1; $i <= $requestsCount; $i++) {
        $ch = $sl ? curl_init($url . "&id=" . $i) : curl_init($url . "?id=" . $i);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, false);
        
        $start = microtime(true);
        $response = curl_exec($ch);
        $end = microtime(true);
        
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        $requestTime = $end - $start;
        $totalTime += $requestTime;
        $times[] = $requestTime;
        
        if ($httpCode != 200) {
            $errors++;
        }
    }
    
    $avgTime = $totalTime / $requestsCount;
    $minTime = min($times);
    $maxTime = max($times);
    
    echo "\n🔍 Результаты ($requestsCount запросов):\n";
    echo "   Общее время: " . round($totalTime, 4) . " сек\n";
    echo "   Среднее время: " . round($avgTime * 1000, 2) . " мс\n";
    echo "   Мин/Макс: " . round($minTime * 1000, 2) . " / " . round($maxTime * 1000, 2) . " мс\n";
    echo "   Ошибки: $errors\n";
    return $avgTime;
}

echo "=== НАГРУЗОЧНОЕ ТЕСТИРОВАНИЕ ===\n";

// Тест 1: быстрый API (10-50 мс)
echo "\n📡 Быстрый API (задержка 10-50 мс):";
runLoadTest("http://localhost:9090/api.php", 50);
runLoadTest("http://localhost:9090/api.php", 100);

// Тест 2: медленный API (~200 мс)
echo "\n🐢 Медленный API (задержка ~200 мс):";
runLoadTest("http://localhost:9090/api.php?slow=1", 50, true);
runLoadTest("http://localhost:9090/api.php?slow=1", 100, true);