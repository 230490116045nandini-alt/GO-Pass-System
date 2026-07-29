<?php

$conn = mysqli_connect("localhost","root","","go_pass");

function cleanMobile($m){
    return substr(preg_replace('/[^0-9]/','',$m),-10);
}

// Approve / Reject
if(isset($_GET['action'])){

    $id = $_GET['ID'];
    $action = $_GET['action'];

    mysqli_query($conn,"UPDATE apply_pass SET status='$action' WHERE ID='$id'");

    header("Location: renew_pass_request.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Renew Pass Request</title>
<link rel="stylesheet" href="panel.css">
</head>

<body>

<h2 align="center">RENEW PASS REQUEST</h2>

<table border="1" cellpadding="10" cellspacing="0">

<tr>
<th>ID</th>
<th>Enrollment</th>
<th>Name</th>
<th>Mobile</th>
<th>College</th>
<th>Sem</th>
<th>Route</th>
<th>Pass Type</th>
<th>Duration</th>
<th>Old Pass</th>
<th>Pass ID</th>
<th>Aadhar</th>
<th>Ration</th>
<th>Photo</th>
<th>Bonafide</th>
<th>Proof</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php

$res = mysqli_query($conn,"SELECT * FROM apply_pass WHERE pass_type='Renew Pass' ORDER BY ID ASC");


while($row=mysqli_fetch_assoc($res))
{

?>

<tr>

<td><?php echo $row['ID']; ?></td>

<td><?php echo $row['enroll']; ?></td>

<td><?php echo $row['fname']; ?></td>

<td><?php echo cleanMobile($row['mobile']); ?></td>

<td><?php echo $row['college']; ?></td>

<td><?php echo $row['sem']; ?></td>

<td><?php echo $row['route']; ?></td>

<td><?php echo $row['pass_type']; ?></td>

<td><?php echo $row['duration']; ?></td>

<td><?php if(!empty($row['oldpass'])){
    ?> <a href = "uploads/<?php echo $row['oldpass']; ?>"target ="_blank">View old pass</a>
    <?php}else{
        echo"-";
    }?>
    </td>
   <td><?php echo $row['passid'];?></td> 

<td><?php echo $row['adharno']; ?></td>

<td><?php echo $row['rationno']; ?></td>

<td>
<img src="uploads/<?php echo $row['photo']; ?>" width="60">
</td>

<td>
<a href="uploads/<?php echo $row['bonofied']; ?>" target="_blank">View</a>
</td>

<td>
<a href="uploads/<?php echo $row['reproof']; ?>" target="_blank">View</a>
</td>

<td><?php echo $row['status']; ?></td>

<td>

<a href="?action=Approved&ID=<?php echo $row['ID']; ?>">
<button>Approve</button>
</a>

<br><br>

<a href="?action=Rejected&ID=<?php echo $row['ID']; ?>">
<button>Reject</button>
</a>

</td>

</tr>

<?php
}
?>

</table>

</body>
</html>