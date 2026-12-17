<?php
use App\Models\CustomerModel;
use PHPUnit\Framework\TestCase;

final class CustomerModelTest extends TestCase {
    private PDO $db;
    private CustomerModel $model;

    protected function setUp(): void {
        $this->db = TestDatabase::create();
        $this->model = new CustomerModel($this->db);
    }

    public function testCreateUpdateAndFindCustomer(): void {
        $id = $this->model->create([
            'full_name' => 'Nguyễn Văn Kiểm Thử',
            'phone' => '0977112233',
            'email' => 'kt@example.com',
            'address' => 'Hà Nội',
            'identity_number' => '001202099988',
            'driver_license' => '790999888777',
            'status' => 'active',
        ]);

        $this->assertGreaterThan(0, $id);
        $customer = $this->model->findById($id);
        $this->assertNotNull($customer);
        $this->assertSame('Nguyễn Văn Kiểm Thử', $customer['full_name']);
        $this->assertSame('0977112233', $customer['phone']);

        $updated = $this->model->update($id, ['address' => 'Cầu Giấy, Hà Nội']);
        $this->assertTrue($updated);
        $after = $this->model->findById($id);
        $this->assertSame('Cầu Giấy, Hà Nội', $after['address']);
    }
}
