<?php

$conn = new mysqli("localhost","root","","project_1_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$fullname = $_POST['fullname'];
$dob = $_POST['dob'];
$bloodgroup = $_POST['bloodgroup'];
$mobile = $_POST['mobile'];
$city = $_POST['city'];

$sql = "INSERT INTO donor_register (full_name, dob, blood_group, mobile, city)
VALUES ('$fullname','$dob','$bloodgroup','$mobile','$city')";

if ($conn->query($sql) === TRUE) {
    echo "<script>
    alert('Registration Successful ❤️');
    window.location.href='search_blood.html';
    </script>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>