<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "frank";

// Create connection
$conn = new mysqli( $servername , $username , $password , $dbname );
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST["first_name"];
    $middle_name = $_POST["middle_name"];
    $surname = $_POST["surname"];
    $username = $_POST["username"];
    $password = $_POST["password"];
    $email = $_POST["email"];
    $mobile_number = $_POST["mobile_number"];
    $facebook = $_POST["facebook"];
    $twitter = $_POST["twitter"];
    $instagram = $_POST["instagram"];
    $cv = $_FILES["cv"]["name"];

    // Validate password
    if (strlen($password) < 10 || !preg_match("/\d/", $password) || !preg_match("/[a-zA-Z]/", $password) || !preg_match("/[!@#$%^&*]/", $password)) {
        die("Password does not meet the requirements.");
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Upload CV
    $target_dir = "../uploads/";
    $target_file = $target_dir . basename($cv);
    if (!move_uploaded_file($_FILES["cv"]["tmp_name"], $target_file)){
        die("Sorry, there was an error uploading your file.");
    }
    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO users (first_name, middle_name, surname, username, password, cv, email, mobile_number, facebook, twitter, instagram) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssssss", $first_name, $middle_name, $surname, $username, $hashed_password, $cv, $email, $mobile_number, $facebook, $twitter, $instagram);

    if ($stmt->execute()) {
        header("Location: ../login.html");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
