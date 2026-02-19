<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "powerfit_hub";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process form data
$customer_name = $_POST['customer_name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$items = $_POST['items'];
$total_amount = $_POST['total_amount'];
$payment_method = $_POST['payment_method'];

// Generate order number
$order_number = 'ORD-' . date('YmdHis');

// Insert into database
$stmt = $conn->prepare("INSERT INTO orders (order_number, customer_name, email, phone, address, items, total_amount, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssds", $order_number, $customer_name, $email, $phone, $address, $items, $total_amount, $payment_method);

if ($stmt->execute()) {
    // Clear cart after successful order
    setcookie('powerfit-cart', '', time() - 3600, '/');
    unset($_COOKIE['powerfit-cart']);
    
    // Format order date
    $order_date = date('F j, Y g:i A');
    
    // Build redirect URL
    $redirectUrl = "success.html?order=" . urlencode($order_number) .
                   "&Name=" . urlencode($customer_name) .
                   "&Email=" . urlencode($email) .
                   "&Phone=" . urlencode($phone) .
                   "&Payment=" . urlencode($payment_method) .
                   "&Date=" . urlencode($order_date) .
                   "&Items=" . urlencode($items) .
                   "&Total=" . urlencode($total_amount);

    // Redirect to success page
    header("Location: " . $redirectUrl);
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>