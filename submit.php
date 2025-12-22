<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "bts_fans";

// Connect to database
$conn = mysqli_connect($host, $user, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get form data
$name = $_POST['name'];
$email = $_POST['email'];
$bias = $_POST['bias'];
$date = $_POST['date'];
$message = $_POST['message'];

// Insert data
$sql = "INSERT INTO contact (name, email, bias, date, message)
        VALUES ('$name', '$email', '$bias', '$date', '$message')";

if (mysqli_query($conn, $sql)) {
        // optional: jump to list after 2 seconds
        header("Refresh:2; url=index.php");
    echo "Thank you for joining the BTS Army! 💜";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}

mysqli_close($conn);
?>
