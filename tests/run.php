<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$testFiles = glob(__DIR__ . '/*Test.php') ?: [];
sort($testFiles);

$passed = 0;
$failed = 0;

foreach ($testFiles as $file) {
    require_once $file;
    $className = basename($file, '.php');
    if (!class_exists($className)) {
        continue;
    }
    $ref = new ReflectionClass($className);
    foreach ($ref->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
        if (!str_starts_with($method->getName(), 'test')) {
            continue;
        }
        $instance = $ref->newInstance();
        try {
            $instance->__runSetUp();
            $method->invoke($instance);
            $instance->__runTearDown();
            $passed++;
            echo "[PASS] {$className}::{$method->getName()}\n";
        } catch (Throwable $e) {
            $failed++;
            echo "[FAIL] {$className}::{$method->getName()} - {$e->getMessage()}\n";
        }
    }
}

echo "\nTotal: {$passed} passed, {$failed} failed\n";
exit($failed > 0 ? 1 : 0);
