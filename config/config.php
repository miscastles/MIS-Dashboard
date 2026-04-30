<?php

$BANK_DATABASES = [
    'mcc' => [
        'host' => 'localhost',
        'port' => '3306',
        'db'   => 'miscastlesdb',
        'user' => 'miscastles',
        'pass' => 'G@X0_Fg.wae]',
    ],
    'bpi' => [
        'host' => 'localhost',
        'port' => '3306',
        'db'   => 'bpi_miscastlesdb',
        'user' => 'bpi_miscastles',
        'pass' => 'G@X0_Fg.wae]',
    ],
    'msp' => [
        'host' => 'localhost',
        'port' => '3306',
        'db'   => 'msp_miscastlesdb',
        'user' => 'msp_miscastles',
        'pass' => 'G@X0_Fg.wae]',
    ],
    'clg' => [
        'host' => 'localhost',
        'port' => '3306',
        'db'   => 'clg_miscastlesdb',
        'user' => 'clg_miscastles',
        'pass' => 'G@X0_Fg.wae]',
    ],
    'tbg' => [
        'host' => 'localhost',
        'port' => '3306',
        'db'   => 'tbg_miscastlesdb',
        'user' => 'tbg_miscastles',
        'pass' => 'G@X0_Fg.wae]',
    ],
    'rcbc' => [
        'host' => 'localhost',
        'port' => '3306',
        'db'   => 'rcbc_miscastlesdb',
        'user' => 'rcbc_miscastles',
        'pass' => 'G@X0_Fg.wae]',
    ],
    'wpy' => [
        'host' => 'localhost',
        'port' => '3306',
        'db'   => 'wpy_miscastlesdb',
        'user' => 'wpy_miscastles',
        'pass' => 'G@X0_Fg.wae]',
    ],
    'sec' => [
        'host' => 'localhost',
        'port' => '3306',
        'db'   => 'sec_miscastlesdb',
        'user' => 'sec_miscastles',
        'pass' => 'G@X0_Fg.wae]',
    ],
    'mcsi' => [
        'host' => 'localhost',
        'port' => '3306',
        'db'   => 'mcsi_miscastlesdb',
        'user' => 'mcsi_miscastles',
        'pass' => 'G@X0_Fg.wae]',
    ],
    'uat' => [
        'host' => 'localhost',
        'port' => '3306',
        'db'   => 'uat_miscastlesdb',
        'user' => 'uat_dev_user',
        'pass' => 'R9@!A7xZ$Q5P',
    ],
    'uat_msp' => [
        'host' => 'localhost',
        'port' => '3306',
        'db'   => 'uat_msp_miscastlesdb',
        'user' => 'uat_dev_user',
        'pass' => 'R9@!A7xZ$Q5P',
    ],
    'uat_bpi' => [
        'host' => 'localhost',
        'port' => '3306',
        'db'   => 'uat_bpi_miscastlesdb',
        'user' => 'uat_dev_user',
        'pass' => 'R9@!A7xZ$Q5P',
    ]
    
];

function getDatabaseConnection($bank) {
    global $BANK_DATABASES;

    //echo '--getDatabaseConnection--'."\n";
    //echo 'bank='.$bank."\n";

    $client = strtolower(trim($bank));
    if (!isset($BANK_DATABASES[$client])) {
        throw new Exception("Unknown bank: $bank");
    }

    $config = $BANK_DATABASES[$client];
    $dsn = "mysql:host={$config['host']};dbname={$config['db']};charset=utf8";

    try {
        $conn = new PDO(
            $dsn,
            $config['user'],
            $config['pass'],
            [
                PDO::MYSQL_ATTR_LOCAL_INFILE => true,                   
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_TIMEOUT => 3600,
                PDO::ATTR_PERSISTENT => false
            ]
        );        

        return $conn;

    } catch (PDOException $e) {
        throw new Exception("Database connection failed: " . $e->getMessage());
    }
}
