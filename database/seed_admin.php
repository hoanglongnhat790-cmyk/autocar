<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit('Not found.');
}

require_once __DIR__ . '/../app/Config/Database.php';

use App\Config\Database;

$email = getenv('VIETCAR_ADMIN_EMAIL') ?: 'admin@gmail.com';
$db = Database::getConnection();

$db->beginTransaction();
try {
    $find = $db->prepare(
        "SELECT id, role FROM accounts WHERE email = :email OR username = :username ORDER BY id ASC LIMIT 1 FOR UPDATE"
    );
    $find->execute([':email' => $email, ':username' => $email]);
    $existing = $find->fetch();

    if ($existing) {
        if ($existing['role'] !== 'admin') {
            throw new RuntimeException('Username/email đã được dùng bởi tài khoản không phải admin; không thay đổi tài khoản này.');
        }
        $db->commit();
        echo "Admin account already exists; credentials were not changed.\n";
        exit(0);
    }

    $password = getenv('VIETCAR_ADMIN_PASSWORD');
    if ($password === false || strlen($password) < 16) {
        throw new RuntimeException('Set VIETCAR_ADMIN_PASSWORD to a unique password of at least 16 characters, then run this script again.');
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    if ($passwordHash === false) {
        throw new RuntimeException('Không thể tạo password hash cho tài khoản quản trị.');
    }

    $save = $db->prepare(
        "INSERT INTO accounts (customer_id, username, email, password_hash, role, status)
         VALUES (NULL, :username, :email, :password_hash, 'admin', 'active')"
    );
    $save->execute([
        ':username' => $email,
        ':email' => $email,
        ':password_hash' => $passwordHash,
    ]);
    $db->commit();
    echo "Admin account created: {$email}\n";
} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    throw $e;
}
