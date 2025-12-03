<?php
include 'koneksi.php';

$type = $_GET['type']; 
$val  = $_GET['val'];

if ($type === "username") {
    $stmt = $koneksi->prepare("SELECT id FROM users WHERE username=?");
} else {
    $stmt = $koneksi->prepare("SELECT id FROM users WHERE email=?");
}

$stmt->bind_param("s", $val);
$stmt->execute();
$stmt->store_result();

echo json_encode([
    "exists" => $stmt->num_rows > 0
]);
?>
