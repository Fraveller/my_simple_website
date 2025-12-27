<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    body{
        background-color: grey;
    }
    body{
    background-color:grey;
    font-size: 150%;
 }
 .container{
        padding:30px 30px;
        margin-top:0%;
    }

    nav {
        display:flex;
        align-items: center;
        justify-content:space-between;
        flex-wrap: wrap;
        background-color: rgba(175, 190, 190, 0.164);
        position:fixed;
        display: flex;
        justify-content: space-between;
        top:0;
        left:0;
        width:100%;
        height:11%;
    }
    nav ul li{
        display:inline-block;
        list-style:none;
        margin:10px 20px;

    }
     nav ul li a{
        content:normal ;
        color:white;
        text-decoration: none;
        font-size:18px;
        position:relative;
     }
     nav ul li a:after{
        content:'';
        width:0;
        height:3px;
        background:red;
        position:absolute;
        left:0;
        bottom:-6px;
        transition:0.5s;
     }
     nav ul li a:hover::after{
        width:100%;
     }
    </style>
</head>
<body>
<div class="container">
                <nav>
                        <ul>
                            <li><a href="MyWebsite.html">Home</a></li>
                            <li><a href="about me.html">About me</a></li>
                            <li><a href="CV.html">CV</a></li>
                            <li><a href="login.html">courses</a></li>
                            <li><a href="register.html">Register</a></li>
                            <li><a href="contact.html">Contact</a></li>
                            
                        </ul>
                </nav>
    </div>
    <button style="color:yellowgreen"><a href="courses.html">back</a></button>
    <?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "frank";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}


// ... (session check and other code)
session_start();

/* // Check if user is logged in
if (!isset($_SESSION['username'])) {
header("Location: login.html");
exit;
}
 */
display_courses();

function display_courses() {
    global $conn; // Access global connection variable
  
    $sql = "SELECT * FROM courses"; // Change table name if different
  
    $result = mysqli_query($conn, $sql);
  
    if (mysqli_num_rows($result) > 0) {
      echo "<table border=2px>";
      echo "<tr><th>Course Name</th><th>Course Code</th><th>Description</th><th>Department</th><th>Semester</th><th>Year</th><th>Instructor</th><th>Grade</th></tr>";
      while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['course_name'] . "</td>";
        echo "<td>" . $row['course_code'] . "</td>";
        echo "<td>" . $row['course_description'] . "</td>";
        echo "<td>" . $row['offering_department'] . "</td>";
        echo "<td>" . $row['semester'] . "</td>";
        echo "<td>" . $row['academic_year'] . "</td>";
        echo "<td>" . $row['instructor_name'] . "</td>";
        echo "<td>" . $row['grade'] . "</td>";
        echo "</tr>";
      }
      echo "</table>";
    } else {
      echo "No courses found.";
    }
  
    mysqli_close($conn);
  }
  
  

?>

<!--     <table border="1">
        <thead >
            <tr>
                <th>Course Name</th>
                <th>Course Code</th>
                <th>Description</th>
                <th>Department</th>
                <th>Semester</th>
                <th>Academic Year</th>
                <th>Instructor</th>
                <th>Grade</th>
            </tr>
        </thead>
    </table>
 --></body>
</html>