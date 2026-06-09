<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM crime_reports
     WHERE user_id='$user_id'
    "
);
if(!$result){
    die(mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
<title>My Reports</title>

<style>

body{
    font-family:Arial;
    background:#f4f6f9;
}

.container{
    width:90%;
    margin:auto;
}

h2{
    color:#1e3a8a;
    text-align:center;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

th{
    background:#2563eb;
    color:white;
}

th,td{
    padding:12px;
    border:1px solid #ddd;
    text-align:center;
}

a{
    text-decoration:none;
    color:white;
    background:#16a34a;
    padding:10px 15px;
    border-radius:5px;
}

</style>

</head>

<body>

<div class="container">

<h2>My Crime Reports</h2>

<a href="dashboard.php">
Back to Dashboard
</a>

<br><br>

<table>

<tr>
    <th>ID</th>
    <th>Crime Type</th>
    <th>Location</th>
    <th>Description</th>
    <th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['crime_type']; ?></td>

<td><?php echo $row['location']; ?></td>

<td><?php echo $row['description']; ?></td>

<td><?php echo $row['status']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>