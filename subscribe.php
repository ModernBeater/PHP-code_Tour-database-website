
<?php
include 'db.php';
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);
$email = filter_var(trim($data['email']), FILTER_VALIDATE_EMAIL);

if (!$email) {
    echo json_encode(["success" => false, "message" => "Invalid email address."]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO subscribers (email) VALUES (?)");
$stmt->bind_param("s", $email);
if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Subscribed successfully!"]);
} else {
    echo json_encode(["success" => false, "message" => "Email already exists or error."]);
}
$stmt->close();
$conn->close();
?>
