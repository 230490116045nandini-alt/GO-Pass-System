<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect("localhost", "root", "", "go_pass");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

$email = $_POST['email'];
$password = $_POST['password'];

// ADMIN LOGIN
$admin = mysqli_query($conn, "SELECT * FROM admin_reg WHERE email='$email' AND password='$password'");

if ($admin && mysqli_num_rows($admin) > 0) {
    $_SESSION['admin'] = $email;
    header("Location: ADMIN_PANEL.PHP");
    exit();
}

// STUDENT LOGIN
$student = mysqli_query($conn, "SELECT * FROM student_reg WHERE email='$email' AND password='$password'");

if ($student && mysqli_num_rows($student) > 0) {
    $_SESSION['email'] = $email;
    header("Location: STUDENT_PANEL.PHP");
    exit();
}

// INVALID LOGIN
echo "<script>
alert('Invalid email or password');
window.location='login.html';
</script>";

mysqli_close($conn);
?>