<?php

$url = "http://localhost:8000/api.php?id=";
$iterations = 50; // Поменяйте на 100 для второго теста

$totalTime = 0;
$errors = 0;

echo "Запуск нагрузочного тестирования ($iterations запросов)...\n";

for ($i = 1; $i <= $iterations; $i++) {
    $start = microtime(true);
    
    $ch = curl_init($url . $i);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    // Игнорируем вывод для ускорения цикла
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    $timeTaken = microtime(true) - $start;
    $totalTime += $timeTaken;
    
    if ($httpCode !== 200) {
        $errors++;
    }
}

$avgTime = $totalTime / $iterations;

echo "--- Результаты тестирования ---\n";
echo "Количество запросов: {$iterations}\n";
echo "Общее время выполнения: " . round($totalTime, 4) . " сек.\n";
echo "Среднее время отклика: " . round($avgTime, 4) . " сек.\n";
echo "Количество ошибок: {$errors}\n";