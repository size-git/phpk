<?php

function findPrimesNaive($n) {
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

function findPrimesOptimized($n) {
    $primes = [];
    for ($i = 2; $i <= $n; $i++) {
        $isPrime = true;
        $limit = sqrt($i);
        for ($j = 2; $j <= $limit; $j++) {
            if ($i % $j == 0) {
                $isPrime = false;
                break;
            }
        }
        if ($isPrime) $primes[] = $i;
    }
    return $primes;
}

$n = 10000;
$iterations = 10;

$totalTimeNaive = 0;
for ($i = 0; $i < $iterations; $i++) {
    $start = microtime(true);
    findPrimesNaive($n);
    $totalTimeNaive += (microtime(true) - $start);
}
$avgNaive = $totalTimeNaive / $iterations;

$totalTimeOptimized = 0;
for ($i = 0; $i < $iterations; $i++) {
    $start = microtime(true);
    findPrimesOptimized($n);
    $totalTimeOptimized += (microtime(true) - $start);
}
$avgOptimized = $totalTimeOptimized / $iterations;

$speedup = $avgNaive / $avgOptimized;

echo "--- Результаты бенчмарка ---\n";
echo "Среднее время (Наивный): " . round($avgNaive, 5) . " сек.\n";
echo "Среднее время (Оптимизированный): " . round($avgOptimized, 5) . " сек.\n";
echo "Коэффициент ускорения: Оптимизированный алгоритм быстрее в " . round($speedup, 2) . " раз(а).\n";