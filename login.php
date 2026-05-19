<?php
session_start();
$servername = "sql108.byetcluster.com";
$db_username = "if0_41920059";
$db_password = "kUTFUvpPjI";
$dbname = "if0_41920059_project_1_db";

$conn = mysqli_connect($servername, $db_username, $db_password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];
    $sql = "SELECT * FROM users WHERE username = '$user'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        // 4. Password verify karna (Jo registration ke waqt hash kiya gaya tha)
        if (password_verify($pass, $row['password'])) {
            
            // Login success: Session variables set karein
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            
            // Redirect to dashboard
            echo "<script>
                    alert('Login Successful! Welcome back.');
                    window.location.href='dashboard.php';
                  </script>";
        } else {
            // Password galat hai
            echo "<script>
                    alert('Invalid Password!');
                    window.location.href='index.html';
                  </script>";
        }
    } else {
        // User nahi mila
        echo "<script>
                alert('No user found with this username!');
                window.location.href='index.html';
              </script>";
    }
}

mysqli_close($conn);
?>