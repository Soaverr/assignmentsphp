<?php
// db_connect.php

$host = 'localhost';
$db   = 'overflow_db'; // ឈ្មោះ database ដែលអ្នកបានបង្កើត
$user = 'root';      // ឈ្មោះ user (ជាទូទៅគឺ root)
$pass = '';          // password (បើប្រើ XAMPP ជាទូទៅគឺទំនេរ "")
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // បើមានបញ្ហាភាប់ភ្ជាប់ វានឹងបង្ហាញសារកំហុស
    die("ការតភ្ជាប់ទៅកាន់ Database បរាជ័យ: " . $e->getMessage());
}
