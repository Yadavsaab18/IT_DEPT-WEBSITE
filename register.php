<?php
include 'db.php';

$name = $_POST['name'] ?? '';
$hall_ticket = $_POST['hall_ticket'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$year = $_POST['year'] ?? '';

if(!$name || !$hall_ticket || !$email || !$password || !$year) {
    echo json_encode(["success" => false, "message" => "All fields required"]);
    exit;
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("SELECT id FROM students WHERE hall_ticket=? OR email=?");
$stmt->bind_param("ss", $hall_ticket, $email);
$stmt->execute(); $stmt->store_result();

if($stmt->num_rows > 0) {
    echo json_encode(["success" => false, "message" => "User already exists"]);
} else {
    $stmt = $conn->prepare("INSERT INTO students (name, hall_ticket, email, password, year) VALUES (?,?,?,?,?)");
    $stmt->bind_param("sssss", $name, $hall_ticket, $email, $hashed_password, $year);
    if($stmt->execute()) echo json_encode(["success" => true]);
    else echo json_encode(["success" => false, "message" => "Database error"]);
}
$stmt->close();
$conn->close();
?>
