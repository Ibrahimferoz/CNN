<?php
// db.php - PDO connection
$DB_HOST = 'localhost';
$DB_NAME = 'dbgyigjkth12uz';
$DB_USER = 'uhb5aexpueoag';
$DB_PASS = 'mscqkwngd00f';
 
 
try {
$pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
} catch (Exception $e) {
// In production, log error instead of echo
echo "Database connection failed: " . htmlspecialchars($e->getMessage());
exit;
}
