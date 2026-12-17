<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\CarColorModel;
use App\Models\CarModel;
use App\Models\CarVariantModel;
use App\Models\CustomerModel;
use App\Models\FavoriteModel;
use App\Models\ReviewModel;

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
            'city'        => is_string($_GET['city'] ?? null) ? $_GET['city'] : 'all',
            'category'    => is_string($_GET['category'] ?? null) ? $_GET['category'] : 'all',
            'brands'      => $brands,
            'fuel'        => is_string($_GET['fuel'] ?? null) ? $_GET['fuel'] : 'all',
            'color'       => is_string($_GET['color'] ?? null) && trim($_GET['color']) !== '' ? trim($_GET['color']) : 'all',
            'max_price'   => $maxPrice > 0 ? $maxPrice : 3000000,
            'features'    => $features,
            'q'           => is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '',
            'pickup_date' => is_string($_GET['pickup_date'] ?? null) ? trim($_GET['pickup_date']) : '',
            'return_date' => is_string($_GET['return_date'] ?? null) ? trim($_GET['return_date']) : '',
            'sort'        => in_array($_GET['sort'] ?? '', ['newest', 'price_asc', 'price_desc'], true) ? $_GET['sort'] : 'newest',
        ];
        $page = max(1, (int)($_GET['page'] ?? 1));
        $pagination = $this->carModel->getFilteredPage($filters, $page);
        $this->view('cars/index', [
            'title'        => 'VietCar - Thuê Xe Tự Lái Hà Nội',
            'cars'         => $pagination['cars'],
            'pagination'   => $pagination,
            'filters'      => $filters,
            'colorOptions' => $this->colorModel->getActiveOptions(),
            'colorHexMap'  => $this->colorModel->getHexMap(),
        ]);
    }

    public function detail(): void {
        $id = (int)($_GET['id'] ?? 0);
        $car = $this->carModel->findById($id);
        if (!$car) {
            $this->redirect('/');
        }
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
        $licenseFront = (string)($loggedCustomer['license_front'] ?? '');
        $hasPrivateLicenseFront = (
            str_starts_with($licenseFront, 'private/customer_docs/')
            || str_starts_with($licenseFront, 'uploads/customers/')
        ) && is_file(__DIR__ . '/../../storage/private/customer_docs/' . basename($licenseFront));
        $hasUploadedDocs = $hasPrivateIdentityFront && $hasPrivateLicenseFront;
        $favoriteCarIds = $customerId > 0 ? $this->favoriteModel->getFavoriteCarIds($customerId, [$id]) : [];

        $prefillPickup = is_string($_GET['pickup_date'] ?? null) ? trim($_GET['pickup_date']) : '';
        $prefillReturn = is_string($_GET['return_date'] ?? null) ? trim($_GET['return_date']) : '';

        $this->view('cars/detail', [
            'title'          => $car['name'] . ' - Chi tiết & Đặt xe tự lái',
            'car'            => $car,
            'bookingUnavailable' => $bookingUnavailable,
            'faceReferenceUrl' => $faceReferenceUrl,
            'hasUploadedDocs' => $hasUploadedDocs,
            'variants'       => $this->variantModel->getActiveByCar($id),
            'loggedCustomer' => $loggedCustomer,
            'isFavorite'     => in_array($id, $favoriteCarIds, true),
            'reviews'        => (new ReviewModel())->getByCar($id),
            'prefillPickup'  => $prefillPickup,
            'prefillReturn'  => $prefillReturn,
            'relatedCars'    => $this->carModel->getRelated($id, 3),
            'colorHexMap'    => $this->colorModel->getHexMap(),
        ]);
    }
}
