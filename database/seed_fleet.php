<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Run this seeder from the command line.');
}

require_once __DIR__ . '/../app/Config/Database.php';

$db = \App\Config\Database::getConnection();
$colors = [
    'Trắng' => '#ffffff',
    'Đen' => '#0f172a',
    'Bạc' => '#cbd5e1',
    'Xám' => '#64748b',
    'Xanh đêm' => '#1e3a8a',
    'Xanh dương' => '#2563eb',
    'Đỏ' => '#dc2626',
    'Nâu' => '#78350f',
];

$imageUrls = [
    'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=900&q=80',
    'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=900&q=80',
    'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=900&q=80',
    'https://images.unsplash.com/photo-1559416523-140ddc3d238c?auto=format&fit=crop&w=900&q=80',
    'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=900&q=80',
    'https://images.unsplash.com/photo-1617788138017-80ad40651399?auto=format&fit=crop&w=900&q=80',
    'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?auto=format&fit=crop&w=900&q=80',
    'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?auto=format&fit=crop&w=900&q=80',
    'https://images.unsplash.com/photo-1542362567-b07e54358753?auto=format&fit=crop&w=900&q=80',
    'https://images.unsplash.com/photo-1583121274602-3e2820c69888?auto=format&fit=crop&w=900&q=80',
    'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?auto=format&fit=crop&w=900&q=80',
    'https://images.unsplash.com/photo-1502877338535-766e1452684a?auto=format&fit=crop&w=900&q=80',
];

$fleet = [
    [
        'name' => 'Toyota Camry 2.5Q 2023',
        'brand' => 'Toyota',
        'category' => '4 chỗ',
        'seats' => 5,
        'transmission' => 'Số tự động',
        'fuel' => 'Xăng',
        'consumption' => '7.5L/100km',
        'price' => 1050000,
        'city' => 'TP.HCM',
        'district' => 'Quận 1, TP.HCM',
        'image' => $imageUrls[0],
        'features' => 'Camera lùi,Cảm biến lùi,Bản đồ GPS,Cửa sổ trời',
        'host' => 'VietCar Premium',
        'description' => 'Sedan hạng D rộng rãi, nội thất tiện nghi, phù hợp công tác và du lịch gia đình.',
        'lat' => 10.7769,
        'lng' => 106.7009,
        'plates' => ['51K-88001', '51K-88002', '51K-88003'],
        'variant_colors' => ['Đen', 'Trắng', 'Bạc'],
    ],
    [
        'name' => 'Honda City RS 2024',
        'brand' => 'Honda',
        'category' => '4 chỗ',
        'seats' => 5,
        'transmission' => 'Số tự động',
        'fuel' => 'Xăng',
        'consumption' => '5.7L/100km',
        'price' => 680000,
        'city' => 'Hà Nội',
        'district' => 'Cầu Giấy, Hà Nội',
        'image' => $imageUrls[1],
        'features' => 'Camera lùi,Cảm biến lùi,Kết nối Bluetooth,Bản đồ GPS',
        'host' => 'Hanoi City Car',
        'description' => 'Sedan đô thị tiết kiệm nhiên liệu, dễ lái và thuận tiện cho những chuyến đi trong thành phố.',
        'lat' => 21.0285,
        'lng' => 105.8048,
        'plates' => ['30K-88004', '30K-88005', '30K-88006'],
        'variant_colors' => ['Trắng', 'Đỏ', 'Đen'],
    ],
    [
        'name' => 'Kia Seltos Premium 2024',
        'brand' => 'Kia',
        'category' => '5 chỗ',
        'seats' => 5,
        'transmission' => 'Số tự động',
        'fuel' => 'Xăng',
        'consumption' => '6.5L/100km',
        'price' => 820000,
        'city' => 'Đà Nẵng',
        'district' => 'Hải Châu, Đà Nẵng',
        'image' => $imageUrls[2],
        'features' => 'Camera 360,Cửa sổ trời,Cảm biến lùi,Bản đồ GPS',
        'host' => 'Danang Drive',
        'description' => 'SUV đô thị gầm cao, khoang hành khách rộng và tiện nghi cho chuyến đi biển.',
        'lat' => 16.0544,
        'lng' => 108.2022,
        'plates' => ['43A-88007', '43A-88008', '43A-88009'],
        'variant_colors' => ['Xám', 'Trắng', 'Xanh đêm'],
    ],
    [
        'name' => 'Mitsubishi Xpander Cross 2023',
        'brand' => 'Mitsubishi',
        'category' => '7 chỗ',
        'seats' => 7,
        'transmission' => 'Số tự động',
        'fuel' => 'Xăng',
        'consumption' => '7.0L/100km',
        'price' => 900000,
        'city' => 'TP.HCM',
        'district' => 'Thủ Đức, TP.HCM',
        'image' => $imageUrls[3],
        'features' => 'Camera lùi,Cảm biến lùi,Bản đồ GPS,Điều hòa tự động',
        'host' => 'Saigon Family Fleet',
        'description' => 'MPV 7 chỗ linh hoạt, nhiều không gian hành lý cho gia đình và nhóm bạn.',
        'lat' => 10.8505,
        'lng' => 106.7717,
        'plates' => ['51G-88010', '51G-88011', '51G-88012'],
        'variant_colors' => ['Bạc', 'Đen', 'Trắng'],
    ],
    [
        'name' => 'Ford Everest Titanium 2024',
        'brand' => 'Ford',
        'category' => '7 chỗ',
        'seats' => 7,
        'transmission' => 'Số tự động',
        'fuel' => 'Dầu',
        'consumption' => '8.5L/100km',
        'price' => 1450000,
        'city' => 'Hà Nội',
        'district' => 'Long Biên, Hà Nội',
        'image' => $imageUrls[4],
        'features' => 'Camera 360,Cửa sổ trời,Cảm biến lùi,Bản đồ GPS',
        'host' => 'Capital SUV',
        'description' => 'SUV 7 chỗ mạnh mẽ, phù hợp đường dài và những chuyến khám phá cùng gia đình.',
        'lat' => 21.0338,
        'lng' => 105.8491,
        'plates' => ['30H-88013', '30H-88014', '30H-88015'],
        'variant_colors' => ['Đen', 'Bạc', 'Xám'],
    ],
    [
        'name' => 'Hyundai Tucson 2.0 Đặc biệt 2024',
        'brand' => 'Hyundai',
        'category' => '5 chỗ',
        'seats' => 5,
        'transmission' => 'Số tự động',
        'fuel' => 'Xăng',
        'consumption' => '7.8L/100km',
        'price' => 980000,
        'city' => 'TP.HCM',
        'district' => 'Bình Thạnh, TP.HCM',
        'image' => $imageUrls[0],
        'features' => 'Camera 360,Cửa sổ trời,Cảm biến lùi,Bản đồ GPS',
        'host' => 'VietCar Premium',
        'description' => 'Crossover 5 chỗ thiết kế hiện đại, vận hành êm và nhiều tiện nghi an toàn.',
        'lat' => 10.8012,
        'lng' => 106.7108,
        'plates' => ['51L-88016', '51L-88017', '51L-88018'],
        'variant_colors' => ['Trắng', 'Đen', 'Đỏ'],
    ],
    [
        'name' => 'VinFast VF e34 Plus 2023',
        'brand' => 'VinFast',
        'category' => 'Xe điện',
        'seats' => 5,
        'transmission' => 'Số tự động',
        'fuel' => 'Điện',
        'consumption' => '285 km/lần sạc',
        'price' => 880000,
        'city' => 'Đà Nẵng',
        'district' => 'Sơn Trà, Đà Nẵng',
        'image' => $imageUrls[5],
        'features' => 'Camera 360,Cảm biến lùi,Bản đồ GPS,Trợ lý giọng nói',
        'host' => 'Green Mobility',
        'description' => 'Xe điện êm ái, thân thiện môi trường, phù hợp khám phá thành phố và vùng ven.',
        'lat' => 16.0678,
        'lng' => 108.2208,
        'plates' => ['43A-88019', '43A-88020', '43A-88021'],
        'variant_colors' => ['Xanh đêm', 'Trắng', 'Bạc'],
    ],
    [
        'name' => 'Honda CR-V G 2023',
        'brand' => 'Honda',
        'category' => '7 chỗ',
        'seats' => 7,
        'transmission' => 'Số tự động',
        'fuel' => 'Xăng',
        'consumption' => '7.4L/100km',
        'price' => 1180000,
        'city' => 'Hà Nội',
        'district' => 'Thanh Xuân, Hà Nội',
        'image' => $imageUrls[2],
        'features' => 'Camera lùi,Cửa sổ trời,Cảm biến lùi,Bản đồ GPS',
        'host' => 'Hanoi Family Car',
        'description' => 'SUV gia đình 7 chỗ, khoang lái rộng, phù hợp đi tỉnh và hành trình dài.',
        'lat' => 20.9998,
        'lng' => 105.8012,
        'plates' => ['30K-88022', '30K-88023', '30K-88024'],
        'variant_colors' => ['Bạc', 'Đen', 'Trắng'],
    ],
    [
        'name' => 'Mazda CX-5 Premium 2024',
        'brand' => 'Mazda',
        'category' => '5 chỗ',
        'seats' => 5,
        'transmission' => 'Số tự động',
        'fuel' => 'Xăng',
        'consumption' => '7.0L/100km',
        'price' => 920000,
        'city' => 'TP.HCM',
        'district' => 'Quận 7, TP.HCM',
        'image' => $imageUrls[3],
        'features' => 'Camera 360,Cửa sổ trời,Cảm biến lùi,Bản đồ GPS',
        'host' => 'Saigon Premium Fleet',
        'description' => 'Crossover sang trọng, cân bằng giữa sự thoải mái và khả năng vận hành linh hoạt.',
        'lat' => 10.7291,
        'lng' => 106.7197,
        'plates' => ['51K-88025', '51K-88026', '51K-88027'],
        'variant_colors' => ['Đỏ', 'Trắng', 'Xám'],
    ],
    [
        'name' => 'Toyota Vios G 2024',
        'brand' => 'Toyota',
        'category' => '4 chỗ',
        'seats' => 5,
        'transmission' => 'Số tự động',
        'fuel' => 'Xăng',
        'consumption' => '5.8L/100km',
        'price' => 620000,
        'city' => 'Đà Nẵng',
        'district' => 'Ngũ Hành Sơn, Đà Nẵng',
        'image' => $imageUrls[11],
        'features' => 'Camera lùi,Cảm biến lùi,Bluetooth,Bản đồ GPS',
        'host' => 'Danang Drive',
        'description' => 'Sedan tiết kiệm, dễ sử dụng và phù hợp cho nhu cầu di chuyển hằng ngày.',
        'lat' => 16.0471,
        'lng' => 108.2462,
        'plates' => ['43A-88028', '43A-88029', '43A-88030'],
        'variant_colors' => ['Trắng', 'Bạc', 'Đen'],
    ],
    [
        'name' => 'Mercedes-Benz C300 AMG 2024',
        'brand' => 'Mercedes',
        'category' => '4 chỗ',
        'seats' => 5,
        'transmission' => 'Số tự động',
        'fuel' => 'Xăng',
        'consumption' => '7.6L/100km',
        'price' => 2250000,
        'city' => 'TP.HCM',
        'district' => 'Quận 1, TP.HCM',
        'image' => $imageUrls[6],
        'features' => 'Camera 360,Cửa sổ trời,Cảm biến lùi,Bản đồ GPS',
        'host' => 'Saigon Luxury Fleet',
        'description' => 'Sedan thể thao hạng sang với gói ngoại thất AMG, nội thất da cao cấp và âm thanh Burmester.',
        'lat' => 10.7756,
        'lng' => 106.7019,
        'plates' => ['51K-88031', '51K-88032', '51K-88033'],
        'variant_colors' => ['Đen', 'Trắng', 'Xanh đêm'],
    ],
    [
        'name' => 'Mercedes-Benz GLC 300 4MATIC 2024',
        'brand' => 'Mercedes',
        'category' => '5 chỗ',
        'seats' => 5,
        'transmission' => 'Số tự động',
        'fuel' => 'Xăng',
        'consumption' => '8.2L/100km',
        'price' => 2650000,
        'city' => 'Hà Nội',
        'district' => 'Hoàn Kiếm, Hà Nội',
        'image' => $imageUrls[7],
        'features' => 'Camera 360,Cửa sổ trời,Cảm biến lùi,Bản đồ GPS',
        'host' => 'Hanoi Luxury Auto',
        'description' => 'SUV hạng sang dẫn động 4 bánh toàn thời gian, êm ái và đẳng cấp cho công tác, sự kiện.',
        'lat' => 21.0289,
        'lng' => 105.8525,
        'plates' => ['30K-88034', '30K-88035', '30K-88036'],
        'variant_colors' => ['Trắng', 'Đen', 'Bạc'],
    ],
];

$db->beginTransaction();
try {
    $addColor = $db->prepare(
        "INSERT IGNORE INTO car_colors (name, hex_code, status) VALUES (:name, :hex_code, 'active')"
    );
    foreach ($colors as $name => $hexCode) {
        $addColor->execute([':name' => $name, ':hex_code' => $hexCode]);
    }

    $findCar = $db->prepare(
        'SELECT id FROM cars WHERE name = :name AND brand = :brand ORDER BY id ASC LIMIT 1'
    );
    $addCar = $db->prepare(
        "INSERT INTO cars
         (name, brand, category, seats, transmission, fuel, consumption, price_per_day,
          city, district, rating, trips, image, features, host_name, description,
          plate_number, plate_type, color, model_year, lat, lng, status)
         VALUES
         (:name, :brand, :category, :seats, :transmission, :fuel, :consumption, :price_per_day,
          :city, :district, 4.9, 0, :image, :features, :host_name, :description,
          :plate_number, 'white', :color, :model_year, :lat, :lng, 'available')"
    );
    $findVariant = $db->prepare('SELECT car_id FROM car_variants WHERE plate_number = :plate LIMIT 1');
    $addVariant = $db->prepare(
        "INSERT INTO car_variants (car_id, color, plate_number, plate_type, image, is_active)
         VALUES (:car_id, :color, :plate_number, 'white', :image, 1)"
    );

    $addedCars = 0;
    $addedVariants = 0;
    foreach ($fleet as $car) {
        $findCar->execute([':name' => $car['name'], ':brand' => $car['brand']]);
        $carId = $findCar->fetchColumn();

        if ($carId === false) {
            $addCar->execute([
                ':name' => $car['name'],
                ':brand' => $car['brand'],
                ':category' => $car['category'],
                ':seats' => $car['seats'],
                ':transmission' => $car['transmission'],
                ':fuel' => $car['fuel'],
                ':consumption' => $car['consumption'],
                ':price_per_day' => $car['price'],
                ':city' => $car['city'],
                ':district' => $car['district'],
                ':image' => $car['image'],
                ':features' => $car['features'],
                ':host_name' => $car['host'],
                ':description' => $car['description'],
                ':plate_number' => $car['plates'][0],
                ':color' => $car['variant_colors'][0],
                ':model_year' => preg_match('/20\d{2}/', $car['name'], $yearMatch) ? (int)$yearMatch[0] : 2024,
                ':lat' => $car['lat'],
                ':lng' => $car['lng'],
            ]);
            $carId = (int)$db->lastInsertId();
            $addedCars++;
        } else {
            $carId = (int)$carId;
        }

        foreach ($car['plates'] as $variantIndex => $plate) {
            $findVariant->execute([':plate' => $plate]);
            $existingCarId = $findVariant->fetchColumn();
            if ($existingCarId !== false) {
                if ((int)$existingCarId !== $carId) {
                    throw new \RuntimeException("Biển số {$plate} đang được gán cho một xe khác.");
                }
                continue;
            }

            $addVariant->execute([
                ':car_id' => $carId,
                ':color' => $car['variant_colors'][$variantIndex],
                ':plate_number' => $plate,
                ':image' => $car['image'],
            ]);
            $addedVariants++;
        }
    }

    $db->commit();
    $totalCars = (int)$db->query('SELECT COUNT(*) FROM cars')->fetchColumn();
    $totalVariants = (int)$db->query('SELECT COUNT(*) FROM car_variants WHERE is_active = 1')->fetchColumn();
    echo "Seed hoàn tất: thêm {$addedCars} xe và {$addedVariants} phiên bản màu/biển số. "
        . "Hiện có {$totalCars} xe và {$totalVariants} phiên bản đang hoạt động.\n";
} catch (\Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    fwrite(STDERR, 'Seed thất bại: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}
