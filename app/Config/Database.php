<?php
namespace App\Config;

use PDO;
use PDOException;

class Database {
    private static ?PDO $instance = null;

    public static function getConnection(): PDO {
        if (self::$instance === null) {
<<<<<<< HEAD
            $environment = strtolower(trim((string)(getenv('APP_ENV') ?: 'development')));
            $configured = [
                'DB_HOST' => getenv('DB_HOST'),
                'DB_NAME' => getenv('DB_NAME'),
                'DB_USER' => getenv('DB_USER'),
                'DB_PASS' => getenv('DB_PASS'),
            ];
            if ($environment === 'production') {
                $missing = array_filter($configured, static fn($value): bool => $value === false || $value === '');
                if ($missing || strtolower((string)$configured['DB_USER']) === 'root') {
                    error_log('[VietCar DB] Production database credentials are missing or use the root account.');
                    http_response_code(500);
                    exit('Server database configuration is incomplete.');
                }
            }

            $host = $configured['DB_HOST'] ?: '127.0.0.1';
            $db = $configured['DB_NAME'] ?: 'vietcar_db';
            $user = $configured['DB_USER'] ?: 'root';
            $pass = $configured['DB_PASS'] !== false ? $configured['DB_PASS'] : '';
            $charset = 'utf8mb4';
            $dsn = "mysql:host={$host};dbname={$db};charset={$charset}";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_STRINGIFY_FETCHES => false,
            ];
            try {
                self::$instance = new PDO($dsn, $user, $pass, $options);
                self::$instance->exec("SET time_zone = '+07:00'");
            } catch (PDOException $e) {
                error_log('[VietCar DB] ' . $e->getMessage());
                http_response_code(500);
                exit('Không thể kết nối cơ sở dữ liệu. Hãy kiểm tra MySQL và cấu hình kết nối trong app/Config/Database.php.');
=======
            $host = getenv('VIETCAR_DB_HOST') ?: '127.0.0.1';
            $port = getenv('VIETCAR_DB_PORT') ?: '3306';
            $db   = getenv('VIETCAR_DB_NAME') ?: 'vietcar_db';
            $user = getenv('VIETCAR_DB_USER') ?: 'root';
            $pass = getenv('VIETCAR_DB_PASS');
            $pass = $pass === false ? '' : $pass;
            $charset = 'utf8mb4';

            $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instance = new PDO($dsn, $user, $pass, $options);
            } catch (PDOException $e) {
                die(
                    "Lỗi kết nối MySQL tại {$host}:{$port}, database '{$db}': "
                    . $e->getMessage()
                    . "<br>Kiểm tra MySQL đang chạy, thông tin đăng nhập và import "
                    . "<code>database/vietcar.sql</code> nếu database chưa tồn tại."
                );
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
            }
        }
        return self::$instance;
    }
}
