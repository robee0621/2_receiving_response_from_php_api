<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$snack = $_POST['snack'] ?? '';
$price = $_POST['price'] ?? '';
$quantity = $_POST['quantity'] ?? '';
$cash = $_POST['cash'] ?? '';

if (empty($quantity) || empty($cash)) {
    echo json_encode(['success' => false, 'message' => 'Please fill out both quantity and cash fields.']);
    exit;
}

if (!is_numeric($price) || !is_numeric($quantity) || !is_numeric($cash) || $quantity <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid input values. Please enter valid numbers.']);
    exit;
}

$totalCost = floatval($price) * intval($quantity);
$cashAmount = floatval($cash);

if ($cashAmount < $totalCost) {
    $message = "Insufficient cash. You need ₱" . number_format($totalCost, 2) . ".";
    echo json_encode(['success' => false, 'message' => $message]);
    exit;
}

$change = $cashAmount - $totalCost;
$message = "Thank you for buying " . htmlspecialchars($snack) . "! Your change is ₱" . number_format($change, 2) . ".";

echo json_encode([
    'success' => true,
    'message' => $message,
    'change' => number_format($change, 2)
]);

?>