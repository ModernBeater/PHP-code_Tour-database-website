<?php
include "db.php";

$sql = "SELECT * FROM carousel_items ORDER BY id DESC";
$result = $conn->query($sql);
$carousel = [];

while ($row = $result->fetch_assoc()) {
    $carousel[] = $row;
}

echo json_encode($carousel);
?>
