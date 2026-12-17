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
        'city' => 'Hà Nội',
        'district' => 'Hai Bà Trưng, Hà Nội',
        'image' => 'images/cars/camry-xam.jpg',
        'features' => 'Camera lùi,Cảm biến lùi,Bản đồ GPS,Cửa sổ trời',
        'host' => 'VietCar Premium',
        'description' => 'Sedan hạng D rộng rãi, nội thất tiện nghi, phù hợp công tác và đón đối tác tại Hà Nội.',
        'lat' => 21.0091,
        'lng' => 105.8548,
        'plates' => ['30K-88001', '30K-88002', '30K-88003'],
        'variant_colors' => ['Xám', 'Bạc', 'Xanh dương'],
        'variant_images' => ['images/cars/camry-xam.jpg', 'images/cars/camry-bac.jpg', 'images/cars/camry-xanh-duong.jpg'],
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
        'image' => 'images/cars/city-trang.jpg',
        'features' => 'Camera lùi,Cảm biến lùi,Kết nối Bluetooth,Bản đồ GPS',
        'host' => 'Hanoi City Car',
        'description' => 'Sedan đô thị tiết kiệm nhiên liệu, dễ lái và thuận tiện cho những chuyến đi trong nội thành Hà Nội.',
        'lat' => 21.0352,
        'lng' => 105.7924,
        'plates' => ['30K-88004', '30K-88005', '30K-88006'],
        'variant_colors' => ['Trắng', 'Đỏ', 'Đen'],
        'variant_images' => ['images/cars/city-trang.jpg', 'images/cars/city-do.jpg', 'images/cars/city-den.jpg'],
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
        'city' => 'Hà Nội',
        'district' => 'Ba Đình, Hà Nội',
        'image' => 'images/cars/seltos-xam.jpg',
        'features' => 'Camera 360,Cửa sổ trời,Cảm biến lùi,Bản đồ GPS',
        'host' => 'Ba Đình Drive',
        'description' => 'SUV đô thị gầm cao, khoang hành khách rộng và tiện nghi cho mọi cung đường Hà Nội.',
        'lat' => 21.0341,
        'lng' => 105.8198,
        'plates' => ['30K-88007', '30K-88008', '30K-88009'],
        'variant_colors' => ['Xám', 'Trắng', 'Xanh đêm'],
        'variant_images' => ['images/cars/seltos-xam.jpg', 'images/cars/seltos-trang.jpg', 'images/cars/seltos-xanh-dem.jpg'],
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
        'city' => 'Hà Nội',
        'district' => 'Hà Đông, Hà Nội',
        'image' => 'images/cars/xpander-bac.jpg',
        'features' => 'Camera lùi,Cảm biến lùi,Bản đồ GPS,Điều hòa tự động',
        'host' => 'Hanoi Family Fleet',
        'description' => 'MPV 7 chỗ linh hoạt, nhiều không gian hành lý cho gia đình và nhóm bạn tại Hà Nội.',
        'lat' => 20.9712,
        'lng' => 105.7789,
        'plates' => ['30K-88010', '30K-88011', '30K-88012'],
        'variant_colors' => ['Bạc', 'Trắng', 'Nâu'],
        'variant_images' => ['images/cars/xpander-bac.jpg', 'images/cars/xpander-trang.jpg', 'images/cars/xpander-nau.jpg'],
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
        'image' => 'images/cars/everest-den.jpg',
        'features' => 'Camera 360,Cửa sổ trời,Cảm biến lùi,Bản đồ GPS',
        'host' => 'Capital SUV',
        'description' => 'SUV 7 chỗ mạnh mẽ, phù hợp đường dài từ Hà Nội đi các tỉnh lân cận.',
        'lat' => 21.0462,
        'lng' => 105.8902,
        'plates' => ['30H-88013', '30H-88014', '30H-88015'],
        'variant_colors' => ['Đen', 'Trắng', 'Bạc'],
        'variant_images' => ['images/cars/everest-den.jpg', 'images/cars/everest-trang.jpg', 'images/cars/everest-bac.jpg'],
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
        'city' => 'Hà Nội',
        'district' => 'Hoàng Mai, Hà Nội',
        'image' => 'images/cars/tucson-bac.jpg',
        'features' => 'Camera 360,Cửa sổ trời,Cảm biến lùi,Bản đồ GPS',
        'host' => 'VietCar Premium',
        'description' => 'Crossover 5 chỗ thiết kế hiện đại, vận hành êm và nhiều tiện nghi an toàn.',
        'lat' => 20.9765,
        'lng' => 105.8476,
        'plates' => ['30L-88016', '30L-88017', '30L-88018'],
        'variant_colors' => ['Bạc', 'Đen', 'Đỏ'],
        'variant_images' => ['images/cars/tucson-bac.jpg', 'images/cars/tucson-den.jpg', 'images/cars/tucson-do.jpg'],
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
        'city' => 'Hà Nội',
        'district' => 'Bắc Từ Liêm, Hà Nội',
        'image' => 'images/cars/vfe34-xanh-dem.jpg',
        'features' => 'Camera 360,Cảm biến lùi,Bản đồ GPS,Trợ lý giọng nói',
        'host' => 'Green Mobility Hà Nội',
        'description' => 'Xe điện êm ái, thân thiện môi trường, phù hợp di chuyển hằng ngày trong nội thành Hà Nội.',
        'lat' => 21.0702,
        'lng' => 105.7745,
        'plates' => ['30K-88019', '30K-88020', '30K-88021'],
        'variant_colors' => ['Xanh đêm', 'Trắng', 'Đỏ'],
        'variant_images' => ['images/cars/vfe34-xanh-dem.jpg', 'images/cars/vfe34-trang.jpg', 'images/cars/vfe34-do.jpg'],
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
        'image' => 'images/cars/crv-bac.jpg',
        'features' => 'Camera lùi,Cửa sổ trời,Cảm biến lùi,Bản đồ GPS',
        'host' => 'Hanoi Family Car',
        'description' => 'SUV gia đình 7 chỗ, khoang lái rộng, xuất phát thuận tiện từ khu vực Thanh Xuân, Hà Nội.',
        'lat' => 20.9968,
        'lng' => 105.8032,
        'plates' => ['30K-88022', '30K-88023', '30K-88024'],
        'variant_colors' => ['Bạc', 'Trắng', 'Xám'],
        'variant_images' => ['images/cars/crv-bac.jpg', 'images/cars/crv-trang.jpg', 'images/cars/crv-xam.jpg'],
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
        'city' => 'Hà Nội',
        'district' => 'Mỹ Đình, Nam Từ Liêm, Hà Nội',
        'image' => 'images/cars/cx5-do.jpg',
        'features' => 'Camera 360,Cửa sổ trời,Cảm biến lùi,Bản đồ GPS',
        'host' => 'Mỹ Đình Fleet',
        'description' => 'Crossover sang trọng, cân bằng giữa sự thoải mái và khả năng vận hành linh hoạt.',
        'lat' => 21.0218,
        'lng' => 105.7704,
        'plates' => ['30K-88025', '30K-88026', '30K-88027'],
        'variant_colors' => ['Đỏ', 'Trắng', 'Xám'],
        'variant_images' => ['images/cars/cx5-do.jpg', 'images/cars/cx5-trang.jpg', 'images/cars/cx5-xam.jpg'],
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
        'city' => 'Hà Nội',
        'district' => 'Đống Đa, Hà Nội',
        'image' => 'images/cars/vios-trang.jpg',
        'features' => 'Camera lùi,Cảm biến lùi,Bluetooth,Bản đồ GPS',
        'host' => 'Hanoi City Drive',
        'description' => 'Sedan tiết kiệm, dễ sử dụng và phù hợp cho nhu cầu di chuyển hằng ngày tại Hà Nội.',
        'lat' => 21.0145,
        'lng' => 105.8235,
        'plates' => ['30K-88028', '30K-88029', '30K-88030'],
        'variant_colors' => ['Trắng', 'Bạc', 'Đen'],
        'variant_images' => ['images/cars/vios-trang.jpg', 'images/cars/vios-bac.jpg', 'images/cars/vios-den.jpg'],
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
        'city' => 'Hà Nội',
        'district' => 'Ba Đình, Hà Nội',
        'image' => 'images/cars/c300-den.jpg',
        'features' => 'Camera 360,Cửa sổ trời,Cảm biến lùi,Bản đồ GPS',
        'host' => 'Hanoi Luxury Fleet',
        'description' => 'Sedan thể thao hạng sang với gói ngoại thất AMG, nội thất da cao cấp và âm thanh Burmester.',
        'lat' => 21.0378,
        'lng' => 105.8384,
        'plates' => ['30K-88031', '30K-88032', '30K-88033'],
        'variant_colors' => ['Đen', 'Trắng', 'Xanh đêm'],
        'variant_images' => ['images/cars/c300-den.jpg', 'images/cars/c300-trang.jpg', 'images/cars/c300-xanh-dem.jpg'],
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
        'image' => 'images/cars/glc300-trang.jpg',
        'features' => 'Camera 360,Cửa sổ trời,Cảm biến lùi,Bản đồ GPS',
        'host' => 'Hanoi Luxury Auto',
        'description' => 'SUV hạng sang dẫn động 4 bánh toàn thời gian, êm ái và đẳng cấp cho công tác, sự kiện tại Hà Nội.',
        'lat' => 21.0289,
        'lng' => 105.8525,
        'plates' => ['30K-88034', '30K-88035', '30K-88036'],
        'variant_colors' => ['Trắng', 'Đen', 'Xanh dương'],
        'variant_images' => ['images/cars/glc300-trang.jpg', 'images/cars/glc300-den.jpg', 'images/cars/glc300-xanh-duong.jpg'],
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
                ':image' => $car['variant_images'][$variantIndex] ?? $car['image'],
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
