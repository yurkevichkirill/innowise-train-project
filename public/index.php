<?php

declare(strict_types=1);

//require_once __DIR__ . '/../vendor/autoload.php';

$host = getenv('POSTGRES_HOST');
$port = getenv('POSTGRES_PORT');
$dbname = getenv('DB_NAME');
$username = getenv('POSTGRES_USER');
$password = getenv('POSTGRES_PASSWORD');

$batchSize = 1000;
$batchCount = 1000;

//$faker = Faker\Factory::create();

try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $curIndex = 6;

    $pdo->beginTransaction();

    for($i = 0; $i < $batchCount; $i++) {
        $values = [];
        $params = [];

        for($j = 1; $j <= $batchSize; $j++) {
            $rowNum = $i * $batchSize + $j;
            $values[] = '(?,?,?)';
            $companyName = substr($faker->company(), 0, 20);
            $phone = strval($faker->phoneNumber());
            $params[] = $rowNum + $curIndex;
            $params[] = $companyName;
            $params[] = $phone;
        }

        $stmt = $pdo->prepare("INSERT INTO shippers (shipper_id, company_name, phone) VALUES " . implode(',', $values));
        $stmt->execute($params);
    }

    $pdo->commit();
} catch (PDOException $e) {
    echo "Error $e";
}