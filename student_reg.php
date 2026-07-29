<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

// Database connection
$conn = mysqli_connect("localhost", "root", "", "go_pass");

// Check connection
if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
    echo"php is working";
    exit();
}

// Get form data
$fname = $_POST['fname'];
$mname = $_POST['mname'];
$lname = $_POST['lname'];
$gender = $_POST['gender'];
$dob = $_POST['dob'];
$enroll = $_POST['enroll'];
$year = $_POST['year'];
$email = $_POST['email'];
$password=$_POST['password'];
//password validation
if(!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*&?])[A-Za-z\d@$!%*&?]{8,}$/', $password)){
    echo "<script>alert('Password must contain:\n At least 8 chracters\n one uppercase\n one lowercase\n one number and \n one special character!');
    window.history.back();</script>";
    exit();
}
$cpassword = $_POST['cpassword'];
//check password match
if($password !== $cpassword){
    echo "<script>alert('Paaword and Confirm password do not match!');window.history.back();</script>";
    exit();
}

$mobile = $_POST['mobile'];
$college = $_POST['college'];
$department = $_POST['department'];

// Insert query
$query = "INSERT INTO student_reg 
(fname, mname, lname, gender, dob, enroll, year, email, password, cpassword, mobile, college, department) 
VALUES 
('$fname','$mname','$lname','$gender','$dob','$enroll','$year','$email','$password','$cpassword','$mobile','$college','$department')";

// Execute query
if (mysqli_query($conn, $query)) {
    echo "<script>alert('Registration Successful'); window.location='student_reg.html';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>