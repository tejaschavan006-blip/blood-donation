<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *"); // Local testing ke liye

$host = "localhost";
$user = "root";
$pass = "";     
$dbname = "project_1_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed"]));
}

// Frontend se data lena
$district = $_GET['district'] ?? '';
$blood_group = $_GET['blood_group'] ?? '';

// SQL Query - Donors search karne ke liye
$sql = "SELECT name as n, phone as p, gender as s, blood_group as bg, latitude, longitude 
        FROM donor
        WHERE district = ? AND blood_group = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $district, $blood_group);
$stmt->execute();
$result = $stmt->get_result();

$donors = [];
while($row = $result->fetch_assoc()) {
    $donors[] = $row;
}

echo json_encode($donors);
$stmt->close();
$conn->close();
?>