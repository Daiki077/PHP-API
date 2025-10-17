<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

// Get the JSON data
$input = json_decode(file_get_contents('php://input'), true);

// Debug: Log the input
error_log("Received input: " . print_r($input, true));

// Check if JSON is valid
if (!$input) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON data', 'debug' => 'No input received']);
    exit;
}

// Define item prices and names
$items = [
    'Manginasal' => ['name' => 'Mang Inasal (Classic mang inasal snack)', 'price' => 10],
    'Kobi' => ['name' => 'Crunchy potato Snacks', 'price' => 15],
    'Kiss' => ['name' => 'Classic filipino snacks', 'price' => 25],
];

// Calculate order details
$orderItems = [];
$total = 0;
$totalItems = 0;

foreach ($items as $key => $item) {
    $quantity = isset($input[$key]) ? (int)$input[$key] : 0;
    if ($quantity > 0) {
        $subtotal = $quantity * $item['price'];
        $orderItems[] = [
            'name' => $item['name'],
            'quantity' => $quantity,
            'price' => $item['price'],
            'subtotal' => $subtotal
        ];
        $total += $subtotal;
        $totalItems += $quantity;
    }
}

// Check if no items selected
if ($totalItems === 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Please select at least one item']);
    exit;
}

// Get payment amount
$payment = isset($input['payment']) ? (float)$input['payment'] : 0;

// Check if payment is sufficient
if ($payment < $total) {
    $shortage = $total - $payment;
    http_response_code(400);
    echo json_encode([
        'error' => 'Insufficient payment!',
        'total' => $total,
        'payment' => $payment,
        'shortage' => $shortage
    ]);
    exit;
}

// Calculate change
$change = $payment - $total;

// Return successful order
echo json_encode([
    'success' => true,
    'items' => $orderItems,
    'total' => $total,
    'payment' => $payment,
    'change' => $change,
    'message' => 'Order processed successfully!'
]);
?>