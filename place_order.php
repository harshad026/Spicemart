<?php
include "db.php";

// JSON data receive karne ke liye
$data = json_decode(file_get_contents('php://input'), true);

if ($data) {
    $name = mysqli_real_escape_string($conn, $data['name']);
    $address = mysqli_real_escape_string($conn, $data['address']);
    $phone = mysqli_real_escape_string($conn, $data['phone']);
    $payment = mysqli_real_escape_string($conn, $data['payment']);
    $total = $data['total'];

    $query = "INSERT INTO orders (customer_name, address, phone, payment_method, total_amount) 
              VALUES ('$name', '$address', '$phone', '$payment', '$total')";

    if (mysqli_query($conn, $query)) {
        echo json_encode(["status" => "success", "message" => "Order saved in DB"]);
    } else {
        echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
    }
}
?>