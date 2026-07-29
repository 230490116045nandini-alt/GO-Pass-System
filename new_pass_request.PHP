<?php
$conn = mysqli_connect("localhost","root","","go_pass");

function cleanMobile($m){
    return substr(preg_replace('/[^0-9]/','',$m),-10);
}

// ✅ APPROVE / REJECT
if(isset($_GET['action'])){
    $id = intval($_GET['ID']);
    $action = $_GET['action'];

    mysqli_query($conn,"UPDATE apply_pass SET status='$action' WHERE ID=$id");

    // ✅ WhatsApp on Approve
    if($action=="Approved"){

        $res = mysqli_query($conn,"SELECT * FROM apply_pass WHERE ID=$id");
        $row = mysqli_fetch_assoc($res);

        $mobile = cleanMobile($row['mobile']);

        $msg = "BUS PASS APPROVED, Receive Pass From Bus Depot!!\n\n";
        $msg .= "Name: ".$row['fname']."\n";
        $msg .= "Enroll: ".$row['enroll']."\n";
        $msg .= "Route: ".$row['route']."\n";
        $msg .= "Duration: ".$row['duration'];

        $url = "https://wa.me/91".$mobile."?text=".urlencode($msg);

        header("Location: $url"); // ✅ Best working
        exit();
    }

    header("Location: admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>New Pass</title>

<link rel="stylesheet" href="panel.css">
</head>

<body>

<h2 align="center">New Pass Request</h2>


<table>

<tr>
<th>ID</th>
<th>Enroll</th>
<th>Name</th>
<th>Mobile</th>
<th>College</th>
<th>Sem</th>
<th>Route</th>
<th>Pass Type</th>
<th>Duration</th>
<th>Aadhar</th>
<th>Ration</th>
<th>Photo</th>
<th>Bonafide</th>
<th>Proof</th>
<th>Old Pass</th>
<th>Pass ID</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
$res = mysqli_query($conn,"SELECT * FROM apply_pass ORDER BY ID DESC");

while($row = mysqli_fetch_assoc($res)){
?>

<tr>

<td>#<?php echo $row['ID']; ?></td>

<td><?php echo $row['enroll']; ?></td>

<td><?php echo htmlspecialchars($row['fname']); ?></td>

<td>+91<?php echo cleanMobile($row['mobile']); ?></td>

<td><?php echo htmlspecialchars($row['college']); ?></td>

<td><?php echo $row['sem']; ?></td>

<td><?php echo $row['route']; ?></td>

<td><?php echo $row['pass_type']; ?></td>

<td><?php echo $row['duration']; ?></td>

<td><?php echo $row['adharno']; ?></td>

<td><?php echo $row['rationno']; ?></td>

<!-- PHOTO -->
<td>
<?php if($row['photo']){ ?>
<img src="uploads/<?php echo $row['photo']; ?>" width="60">
<?php } ?>
</td>

<!-- BONAFIDE -->
<td>
<a href="uploads/<?php echo $row['bonofied']; ?>" target="_blank">View</a>
</td>

<!-- PROOF -->
 <!-- PROOF -->
<td>
<?php
if ($row['reproof'] == "No Residence Proof") {
    echo "No Residence Proof";
} elseif (!empty($row['reproof'])) {
    echo "<a href='uploads/".$row['reproof']."' target='_blank'>View File</a>";
} else {
    echo "-";
}
?>
</td>
<td><?php if(!empty($row['oldpass'])){
    echo"<a href = 'uploads/".
    $row['oldpass']."'target='_blank'>View old Pass</a>";
}else{
    echo"-";}?>

    </td>
   <td><?php echo $row['passid'];?></td> 

<td><?php echo $row['status']; ?></td>

<td>
<a href="?action=Approved&ID=<?php echo $row['ID']; ?>">
<button class="btn approve">Approve</button>
</a>

<br><br>

<a href="?action=Rejected&ID=<?php echo $row['ID']; ?>">
<button class="btn reject">Reject</button>
</a>
</td>

</tr>

<?php } ?>

</table>

</body>
</html>