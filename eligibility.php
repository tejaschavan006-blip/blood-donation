<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "project_1_db"; // Yahan 'blood_bank' ki jagah 'project-1' kar diya

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Form se data lena
$age = $_POST['age'];
$weight = $_POST['weight'];
$lastDonation = $_POST['lastDonation'];

$result = "";
$reason = "";

// Logic check
if ($age >= 18 && $age <= 65 && $weight >= 50 && $lastDonation != "recent") {
    $result = "Eligible";
} else {
    $result = "Not Eligible";

    if ($age < 18) {
        $reason = "Age below 18";
    } elseif ($weight < 50) {
        $reason = "Weight below 50kg";
    } elseif ($lastDonation == "recent") {
        $reason = "Recently donated";
    }
}

// SQL Query mein Table ka naam 'eligibility' kar diya
$sql = "INSERT INTO eligibility (age, weight, last_donation, result) 
        VALUES ('$age', '$weight', '$lastDonation', '$result')";

if ($conn->query($sql) === TRUE) {
    echo json_encode([
        "status" => $result,
        "reason" => $reason
    ]);
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>