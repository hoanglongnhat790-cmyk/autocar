<?php
use App\Models\AccountModel;
use App\Models\CustomerModel;
use PHPUnit\Framework\TestCase;

final class AccountModelTest extends TestCase {
    private PDO $db;
    private AccountModel $model;
    private CustomerModel $customers;

    protected function setUp(): void {
        $this->db = TestDatabase::create();
        $this->model = new AccountModel($this->db);
        $this->customers = new CustomerModel($this->db);
    }

    public function testCreateFindAndPasswordResetFlow(): void {
        $customerId = $this->customers->create([
            'full_name' => 'Khách Kiểm Thử',
            'phone' => '0988777666',
            'email' => 'reset.test@example.com',
            'status' => 'active',
        ]);

        $accountId = $this->model->create([
            'customer_id' => $customerId,
            'username' => 'reset.test',
            'email' => 'reset.test@example.com',
            'password_hash' => password_hash('MatKhau@123', PASSWORD_DEFAULT),
            'role' => 'customer',
            'status' => 'active',
        ]);

        $this->assertGreaterThan(0, $accountId);
        $found = $this->model->findForCustomerLogin('0988777666');
        $this->assertNotNull($found);
        $this->assertSame('reset.test', $found['username']);

        $token = $this->model->createPasswordResetToken($accountId);
        $valid = $this->model->findValidResetToken($token);
        $this->assertNotNull($valid);
        $this->assertSame($accountId, (int)$valid['account_id']);

        $consumed = $this->model->consumeResetTokenAndUpdatePassword($token, 'MatKhauMoi@456');
        $this->assertTrue($consumed);
        $this->assertNull($this->model->findValidResetToken($token));

        $updated = $this->model->findById($accountId);
        $this->assertTrue(password_verify('MatKhauMoi@456', $updated['password_hash']));
    }
}
