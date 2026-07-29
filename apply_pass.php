<?php

// Database connection
$conn = mysqli_connect("localhost", "root", "", "go_pass");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

// Get form data
$fname = $_POST['fname'];
$gender = $_POST['gender'];
$address = $_POST['address'];
$pincode = $_POST['pincode'];
$mobile = $_POST['mobile'];
$email=$_POST['email'];
$college = $_POST['college'];
$branch = $_POST['branch'];
$sem = $_POST['sem'];
$enroll = $_POST['enroll'];
$route = $_POST['route'];
$distns = $_POST['distns'];
$duration = $_POST['duration'];
$passid = isset($_POST['passid'])?
$_POST['passid']:"";
$adharno = $_POST['adharno'];
$status = "Pending";
$pass_type = "New pass";

$uploads ="uploads/";
$oldpass = "";

    if(isset($_FILES['oldpass']) && $_FILES['oldpass']['error']==0){

        if(!file_exists("uploads")){
            mkdir("uploads");
        }

        $oldpass = time()."_".$_FILES['oldpass']['name'];

        move_uploaded_file(
        $_FILES['oldpass']['tmp_name'],
        "uploads/".$oldpass);

    }

// Create uploads folder if not exists
if (!file_exists($uploads)) {
    mkdir($uploads, 0777, true);
}

// File Upload (Photo)
$photo = '';
if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
    $photo = $_FILES['photo']['name'];
    move_uploaded_file($_FILES['photo']['tmp_name'], $uploads . $photo);
}

// File Upload (Residence Proof)
// Ration Number
$rationno = trim($_POST['rationno']);

// Residence Proof
$reproof = "No Residence Proof";

if (isset($_FILES['reproof']) &&
    $_FILES['reproof']['error'] == 0 &&
    !empty($_FILES['reproof']['name'])) {

    $reproof = time() . "_" . basename($_FILES['reproof']['name']);

    move_uploaded_file(
        $_FILES['reproof']['tmp_name'],
        $uploads . $reproof
    );
}


//file upload(bonofied)
$bonofied = '';
if (isset($_FILES['bonofied']) && $_FILES['bonofied']['error'] == 0) {
    $bonofied = $_FILES['bonofied']['name'];
    move_uploaded_file($_FILES['bonofied']['tmp_name'], $uploads . $bonofied);
}


// Insert query - FIXED SQL SYNTAX
$query = "INSERT INTO apply_pass 
(fname, gender, address, pincode, mobile, email, college, branch, sem, enroll, route, distns, duration, bonofied, photo, adharno, rationno, reproof, status, pass_type,oldpass,passid) 
VALUES ('$fname','$gender','$address','$pincode','$mobile','$email','$college','$branch','$sem','$enroll','$route','$distns','$duration','$bonofied','$photo','$adharno','$rationno','$reproof','$status','$pass_type','$oldpass','$passid')";

// Execute query
if (mysqli_query($conn, $query)) {
    echo "<script>alert('Application Submitted Successfully'); window.location='go_hompage.html';</script>";
} else {
    echo "<script>alert('Error: " . mysqli_error($conn) . "'); window.history.back();</script>";
}

// Close connection
mysqli_close($conn);

?>