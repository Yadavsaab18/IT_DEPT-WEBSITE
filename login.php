<?php
include 'db.php';

$hall_ticket = $_POST['hall_ticket'] ?? '';
$password = $_POST['password'] ?? '';

$stmt = $conn->prepare("SELECT * FROM students WHERE hall_ticket=?");
$stmt->bind_param("s", $hall_ticket);
$stmt->execute();
$result = $stmt->get_result();

if($row = $result->fetch_assoc()) {
    if(password_verify($password, $row['password'])) {
        echo json_encode([
            "success" => true,
            "user" => [
                "id" => $row['id'],
                "name" => $row['name'],
                "hall_ticket" => $row['hall_ticket'],
                "email" => $row['email'],
                "year" => $row['year']
            ]
        ]);
    } else {
        echo json_encode(["success" => false, "message" => "Wrong password"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "User not found"]);
}
$stmt->close(); $conn->close();
?>
