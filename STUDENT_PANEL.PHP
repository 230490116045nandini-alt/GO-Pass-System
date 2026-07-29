<?php
session_start();
if(!isset($_SESSION['email'])){
    header("Location: login.html");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "go_pass");
if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

$email = $_SESSION['email'];

// ✅ Get student enroll from student_reg using email
$student_result = mysqli_query($conn, "SELECT enroll FROM student_reg WHERE email='$email'");
$student = mysqli_fetch_assoc($student_result);
$enroll = $student['enroll'] ?? '';

// Fetch ALL applications (Apply + Renew) for this student
$result = mysqli_query($conn, " 
    
    -- Apply Pass applications
    SELECT ID, fname, college, branch, route, enroll, distns, duration, 
    pass_type, status, sem, 'Apply' as type, '' as oldpass
    FROM apply_pass 
    WHERE enroll='$enroll'
    
    UNION ALL 
    
    -- Renew Pass applications  
    SELECT r.ID, a.fname, a.college, a.branch, r.route, r.enroll, a.distns, 
    r.duration, 'Renew pass' as pass_type, r.status, a.sem, 'Renew' as type, 
    r.oldpass
    FROM renew_pass r 
    JOIN apply_pass a ON r.enroll = a.enroll 
    WHERE r.enroll='$enroll'
    
    ORDER BY ID DESC
");
if(!$result){
    die("sql error:".mysqli_error($conn));
    }
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html>
<head>
    <script> if(window.history.replaceState){
        window.history.replaceState(null,null, window.location.href);
    }</script>
    <title>Student Panel</title>
    <link rel="stylesheet" href="panel.css">
    
</head>

<body>
<header>
    <h1>Student Panel - Enrollment: <?php echo htmlspecialchars($enroll); ?></h1>
    <button class="logout" onclick="window.location.href='logout.php'">Logout</button>
</header>

<div class="container">
    <h2>My All Applications History</h2>
    
    <?php if(mysqli_num_rows($result) == 0) { ?>
        <div style="text-align:center; padding:50px; color:gray;">
            No applications found
        </div>
    <?php } else { ?>
    
    <table border="1">
        <tr>
            <th>ID</th>
           
            <th>Name</th>
            <th>College</th>
            <th>Branch</th>
            <th>Sem</th>
             <th>Enrollment</th>
            <th>Pass Type</th>
            <th>Route</th>
           
            <th>Distance</th>
            <th>Duration</th>
             <th>Old Pass</th>
            <th>Status</th>
        </tr>
        <?php 
        while($row = mysqli_fetch_assoc($result)) { 
            $status_class = strtolower($row['status'] ?? 'pending');
        ?>
        <tr class="type-<?php echo strtolower($row['type']); ?>">
            <td><?php echo $row['ID']; ?></td>
           
            <td><?php echo htmlspecialchars($row['fname']); ?></td>
            <td><?php echo htmlspecialchars($row['college']); ?></td>
            <td><?php echo htmlspecialchars($row['branch']); ?></td>
            <td><?php echo $row['sem'] ?? "-"; ?></td>
             <td><?php echo htmlspecialchars($row['enroll']); ?></td>
            <td>
                <strong style="color: 
                    <?php echo $row['pass_type']=='Renew pass' ? 'blue' : 'purple'; ?>
                ">
                <?php echo $row['pass_type']; ?>
                </strong>
            </td>
             
            <td><?php echo htmlspecialchars($row['route']); ?></td>
            
            <td><?php echo $row['distns']; ?></td>
            <td><?php echo $row['duration']; ?></td>
            
            <td>
                <?php if($row['pass_type'] == 'Renew pass' && !empty($row['oldpass'])) { ?>
                    <a href="uploads/<?php echo htmlspecialchars($row['oldpass']); ?>" target="_blank">View</a>
                <?php } else { ?>
                    -
                <?php } ?>
            </td>
            <td class="<?php echo $status_class; ?>">
                <?php echo ucfirst($row['status'] ?? 'Pending'); ?>
            </td>
        </tr>
        <?php } ?>
    </table>
    
    <?php } ?>
</div>

<script src="panel.js"></script>
</body>
</html>

<?php mysqli_close($conn); ?>