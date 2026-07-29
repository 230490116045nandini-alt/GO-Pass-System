<?php

// Database connection
$conn = mysqli_connect("localhost", "root", "", "go_pass");

// Check connection
if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

// Get form data
$fname = $_POST['fname'];
$mname = $_POST['mname'];
$lname = $_POST['lname'];
$gender = $_POST['gender'];
$adminid = $_POST['adminid'];
$email = $_POST['email'];
$password = $_POST['password'];
//password validation
if(!preg_match('/^(?=.*[]a-z)(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*&?])[A-Za-z\d@$!%*&]{8,}$/', $password)){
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

// Insert query
$query = "INSERT INTO admin_reg 
(fname, mname, lname, gender, adminid, email, password, cpassword, mobile) 
VALUES 
('$fname','$mname','$lname','$gender','$adminid','$email','$password','$cpassword','$mobile')";

// Execute query
if (mysqli_query($conn, $query)) {
    echo "<script>alert('Admin Registered Successfully'); window.location='admin_reg.html';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}

// Close connection
mysqli_close($conn);

?>