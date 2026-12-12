<?php
namespace App\Controllers;

use App\Core\Controller;
<<<<<<< HEAD
use App\Models\CarColorModel;
use App\Models\CarModel;
use App\Models\CarVariantModel;
use App\Models\CustomerModel;
use App\Models\FavoriteModel;

class CarController extends Controller {
    private CarModel $carModel;
    private CarColorModel $colorModel;
    private CarVariantModel $variantModel;
    private CustomerModel $customerModel;
    private FavoriteModel $favoriteModel;

    public function __construct() {
        $this->carModel = new CarModel();
        $this->colorModel = new CarColorModel();
        $this->variantModel = new CarVariantModel();
        $this->customerModel = new CustomerModel();
        $this->favoriteModel = new FavoriteModel();
    }

    public function index(): void {
        $brands = is_array($_GET['brands'] ?? null) ? array_values(array_filter($_GET['brands'], 'is_string')) : [];
        $features = is_array($_GET['features'] ?? null) ? array_values(array_filter($_GET['features'], 'is_string')) : [];
        $maxPrice = isset($_GET['max_price']) ? (int)$_GET['max_price'] : 3000000;

        $filters = [
            'city'      => is_string($_GET['city'] ?? null) ? $_GET['city'] : 'all',
            'category'  => is_string($_GET['category'] ?? null) ? $_GET['category'] : 'all',
            'brands'    => $brands,
            'fuel'      => is_string($_GET['fuel'] ?? null) ? $_GET['fuel'] : 'all',
            'color'     => is_string($_GET['color'] ?? null) && trim($_GET['color']) !== '' ? trim($_GET['color']) : 'all',
            'max_price' => $maxPrice > 0 ? $maxPrice : 3000000,
            'features'  => $features,
            'q'         => is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '',
            'sort'      => in_array($_GET['sort'] ?? '', ['newest', 'price_asc', 'price_desc'], true) ? $_GET['sort'] : 'newest',
        ];
        $page = max(1, (int)($_GET['page'] ?? 1));
        $pagination = $this->carModel->getFilteredPage($filters, $page);
        $this->view('cars/index', [
            'title'        => 'VietCar - Thuê Xe Tự Lái Toàn Quốc',
            'cars'         => $pagination['cars'],
            'pagination'   => $pagination,
            'filters'      => $filters,
            'colorOptions' => $this->colorModel->getActiveOptions(),
            'colorHexMap'  => $this->colorModel->getHexMap(),
=======
use App\Models\CarModel;

class CarController extends Controller {
    private CarModel $carModel;

    public function __construct() {
        $this->carModel = new CarModel();
    }

    public function index(): void {
        $filters = [
            'city'      => $_GET['city'] ?? 'all',
            'category'  => $_GET['category'] ?? 'all',
            'brands'    => $_GET['brands'] ?? [],
            'fuel'      => $_GET['fuel'] ?? 'all',
            'max_price' => isset($_GET['max_price']) ? (int)$_GET['max_price'] : 3000000,
            'features'  => $_GET['features'] ?? [],
        ];
        
        $cars = $this->carModel->getFiltered($filters);
        $this->view('cars/index', [
            'title'   => 'VietCar - Thuê Xe Tự Lái Toàn Quốc',
            'cars'    => $cars,
            'filters' => $filters
        ]);
    }

    public function home(): void {
        $featured = $this->carModel->getFeatured(8);
        $this->view('home/index', [
            'title'    => 'Trang chủ - AutoCar',
            'featured' => $featured
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
        ]);
    }

    public function detail(): void {
        $id = (int)($_GET['id'] ?? 0);
        $car = $this->carModel->findById($id);
        if (!$car) {
            $this->redirect('/');
        }
<<<<<<< HEAD
        $bookingUnavailable = (string)($_SESSION['flash_booking_unavailable'] ?? '');
        unset($_SESSION['flash_booking_unavailable']);
        $customerId = (int)($_SESSION['customer_id'] ?? 0);
        $loggedCustomer = $customerId > 0 ? $this->customerModel->findById($customerId) : null;
        $identityFront = (string)($loggedCustomer['identity_front'] ?? '');
        $hasPrivateIdentityFront = (
            str_starts_with($identityFront, 'private/customer_docs/')
            || str_starts_with($identityFront, 'uploads/customers/')
        ) && is_file(__DIR__ . '/../../storage/private/customer_docs/' . basename($identityFront));
        $faceReferenceUrl = $hasPrivateIdentityFront
            ? customer_document_url($identityFront, (int)$loggedCustomer['id'])
            : '';
        $favoriteCarIds = $customerId > 0 ? $this->favoriteModel->getFavoriteCarIds($customerId, [$id]) : [];

        $this->view('cars/detail', [
            'title'          => $car['name'] . ' - Chi tiết & Đặt xe tự lái',
            'car'            => $car,
            'bookingUnavailable' => $bookingUnavailable,
            'faceReferenceUrl' => $faceReferenceUrl,
            'variants'       => $this->variantModel->getActiveByCar($id),
            'loggedCustomer' => $loggedCustomer,
            'isFavorite'     => in_array($id, $favoriteCarIds, true),
            'relatedCars'    => $this->carModel->getRelated($id, 3),
            'colorHexMap'    => $this->colorModel->getHexMap(),
=======
        $this->view('cars/detail', [
            'title' => $car['name'] . ' - Đặt xe tự lái',
            'car'   => $car
>>>>>>> 5418f2bfe33025b3c4214ab5a5ed2a5ee79a8e34
        ]);
    }
}