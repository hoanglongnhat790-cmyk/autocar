<?php
namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\CarModel;
use App\Models\DashboardModel;
use App\Models\SupportTicketModel;

class AdminController extends AdminBaseController {
    public function index(): void {
        $dashboard = new DashboardModel();

        $this->view('admin/index', [
            'title'         => 'Tổng quan quản trị - VietCar',
            'stats'         => $dashboard->getOverview(),
            'revenueMonths' => $dashboard->getRevenueByMonth(),
            'topCars'       => $dashboard->getTopCars(),
            'carStatus'     => (new CarModel())->getStatusCounts(),
            'recentBookings'=> (new BookingModel())->getRecent(6),
            'expiringDocs'  => $dashboard->getExpiringDocuments(30),
            'openSupportTickets' => (new SupportTicketModel())->getStats()['open'],
        ]);
    }

    /** API cho bản đồ giám sát đội xe. */
    public function getLocations(): void {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode((new CarModel())->getLocations());
        exit;
    }

    // Không cung cấp API giả lập GPS để tránh hiển thị dữ liệu vị trí không có thật.
}
