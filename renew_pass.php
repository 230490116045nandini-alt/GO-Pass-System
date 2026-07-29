<?php

$conn = mysqli_connect("localhost","root","","go_pass");

if(!$conn){
    die("Connection Failed");
}

$enroll = $_POST['enroll'];
$passid = $_POST['passid'];
$mobile = $_POST['mobile'];
$route = $_POST['route'];
$duration = $_POST['duration'];

$passid = $_POST['passid'];

$status = "Pending";
$pass_type = "Renew Pass";

// Fetch old student details
$check = mysqli_query($conn,"SELECT * FROM apply_pass WHERE enroll='$enroll' ORDER BY ID DESC LIMIT 1");

if(mysqli_num_rows($check)>0){

    $row = mysqli_fetch_assoc($check);

    $fname     = $row['fname'];
    $gender    = $row['gender'];
    $address   = $row['address'];
    $pincode   = $row['pincode'];
    $email     = $row['email'];
    $college   = $row['college'];
    $branch    = $row['branch'];
    $sem       = $row['sem'];
    $distns    = $row['distns'];

    $adharno   = $row['adharno'];
    $rationno  = $row['rationno'];

    $photo     = $row['photo'];
    $bonofied  = $row['bonofied'];
    $reproof   = $row['reproof'];

    // Upload Old Pass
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

    // Insert Renew Request in apply_pass table

    $query="INSERT INTO apply_pass
    (fname,gender,address,pincode,mobile,email,college,branch,sem,enroll,route,distns,duration,oldpass,passid,bonofied,photo,adharno,rationno,reproof,status,pass_type)

    VALUES

    ('$fname','$gender','$address','$pincode','$mobile','$email','$college','$branch','$sem','$enroll','$route','$distns','$duration','$oldpass','$passid','$bonofied','$photo','$adharno','$rationno','$reproof','$status','$pass_type')";

    if(mysqli_query($conn,$query))
    {
        echo "<script>
        alert('Renew Pass Request Submitted Successfully');
        window.location='student_panel.php';
        </script>";
    }
    else
    {
        echo mysqli_error($conn);
    }

}
else{

    echo "<script>
    alert('Enrollment Number Not Found');
    window.history.back();
    </script>";

}

mysqli_close($conn);

?>