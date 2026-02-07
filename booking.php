<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $destination = $_POST['destination'];
    $persons = $_POST['persons'];
    $category = $_POST['category'];
    $message = $_POST['message'];

    $sql = "INSERT INTO bookings (name, email, phone, destination, persons, category, special_request) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $name, $email, $phone, $destination, $persons, $category, $message);

    if ($stmt->execute()) {
        echo "<script>alert('Booking successful!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Error: Could not book.'); window.location.href='index.php';</script>";
    }
}
?>
