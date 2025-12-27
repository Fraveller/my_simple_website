<?php
// Define database connection variables
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "frank";

// Create a connection to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Define variables and initialize with empty values
$courseName = $courseCode = $courseDescription = $department = $semester = $academicYear = $instructor = $results = "";

// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get input values
    $courseName = trim($_POST["courseName"]);
    $courseCode = trim($_POST["courseCode"]);
    $courseDescription = trim($_POST["courseDescription"]);
    $department = trim($_POST["department"]);
    $semester = trim($_POST["semester"]);
    $academicYear = trim($_POST["academicYear"]);
    $instructor = trim($_POST["instructor"]);
    $results = trim($_POST["results"]);

 // Prepare an insert statement
 $sql = "INSERT INTO courses (course_name, course_code, course_description, offering_department, semester, academic_year, instructor_name, grade) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

 if ($stmt = $conn->prepare($sql)) {
     // Bind variables to the prepared statement as parameters
     $stmt->bind_param("ssssssss", $courseName, $courseCode, $courseDescription, $department, $semester, $academicYear, $instructor, $results);

     // Attempt to execute the prepared statement
     if ($stmt->execute()) {
         // Records created successfully. Redirect to courses page
         header("location: ../courses.html");
         exit();
     } else {
         echo "Something went wrong. Please try again later.";
     }
 }

 

 // Close statement
 $stmt->close();
}

// Fetch data from the database
$sql = "SELECT * FROM courses";
$result = $conn->query($sql);

// Close connection
$conn->close();
?>