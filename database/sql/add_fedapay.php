<?php

$host = '127.0.0.1';
$db   = 'u265560505_ptc25';
$user = 'u265560505_ptc25';
$pass = 'U265560505_ptc25';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    
    $sql = "INSERT INTO gateways (name, code, type, credentials, image, status, min_amount, max_amount, test_mode, created_at, updated_at)
            VALUES (
                'FedaPay',
                'fedapay',
                'payment',
                '{\"api_key\":\"\",\"secret_key\":\"\",\"sandbox\":true,\"currency\":\"XOF\"}',
                'assets/global/gateway/fedapay.png',
                1,
                1,
                1000000,
                1,
                NOW(),
                NOW()
            )";
    
    $pdo->exec($sql);
    echo "FedaPay gateway added successfully\n";
    
} catch (\PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}