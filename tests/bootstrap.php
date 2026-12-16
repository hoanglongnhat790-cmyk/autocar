<?php
declare(strict_types=1);

$autoload = __DIR__ . '/../vendor/autoload.php';
if (is_file($autoload)) {
    require_once $autoload;
} else {
    spl_autoload_register(static function (string $class): void {
        $prefix = 'App\\';
        if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
            return;
        }
        $relative = substr($class, strlen($prefix));
        $file = __DIR__ . '/../app/' . str_replace('\\', '/', $relative) . '.php';
        if (is_file($file)) {
            require_once $file;
        }
    });
}

require_once __DIR__ . '/../app/Core/helpers.php';

if (!class_exists('PHPUnit\\Framework\\TestCase')) {
    eval('namespace PHPUnit\\Framework;
    class AssertionFailedError extends \\RuntimeException {}
    abstract class TestCase {
        protected function setUp(): void {}
        protected function tearDown(): void {}
        public function __runSetUp(): void { $this->setUp(); }
        public function __runTearDown(): void { $this->tearDown(); }
        protected function assertSame($expected, $actual, string $msg = ""): void {
            if ($expected !== $actual) {
                throw new AssertionFailedError($msg ?: "Failed asserting that " . var_export($actual, true) . " is identical to " . var_export($expected, true));
            }
        }
        protected function assertTrue($cond, string $msg = ""): void {
            if ($cond !== true) throw new AssertionFailedError($msg ?: "Failed asserting that condition is true.");
        }
        protected function assertFalse($cond, string $msg = ""): void {
            if ($cond !== false) throw new AssertionFailedError($msg ?: "Failed asserting that condition is false.");
        }
        protected function assertNotNull($val, string $msg = ""): void {
            if ($val === null) throw new AssertionFailedError($msg ?: "Failed asserting that value is not null.");
        }
        protected function assertNull($val, string $msg = ""): void {
            if ($val !== null) throw new AssertionFailedError($msg ?: "Failed asserting that value is null.");
        }
        protected function assertGreaterThan($expected, $actual, string $msg = ""): void {
            if (!($actual > $expected)) throw new AssertionFailedError($msg ?: "Failed asserting that {$actual} > {$expected}.");
        }
        protected function assertNotEmpty($val, string $msg = ""): void {
            if (empty($val)) throw new AssertionFailedError($msg ?: "Failed asserting that value is not empty.");
        }
    }');
}

final class TestDatabase {
    private static ?PDO $pdo = null;

    public static function create(): PDO {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $port = getenv('DB_PORT') ?: '3306';
        $user = getenv('DB_USER') ?: 'root';
        $pass = getenv('DB_PASS') !== false ? (string)getenv('DB_PASS') : '';
        $dbName = 'vietcar_db_test';

        $rootPdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        $schemaSql = file_get_contents(__DIR__ . '/../database/vietcar.sql');
        if ($schemaSql === false) {
            throw new RuntimeException('Cannot read database/vietcar.sql');
        }
        $schemaSql = str_replace('vietcar_db', $dbName, $schemaSql);
        $rootPdo->exec($schemaSql);

        self::$pdo = new PDO("mysql:host={$host};port={$port};dbname={$dbName};charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);

        register_shutdown_function(static function () use ($rootPdo, $dbName): void {
            try {
                $rootPdo->exec("DROP DATABASE IF EXISTS `{$dbName}`");
            } catch (Throwable $e) {
            }
        });

        return self::$pdo;
    }
}
