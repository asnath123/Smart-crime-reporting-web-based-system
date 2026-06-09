<?php
include 'db.php';

$id = $_GET['id'];

if(isset($_POST['update'])){

    $status = $_POST['status'];

    mysqli_query(
        $conn,
        "UPDATE crime_reports
         SET status='$status'
         WHERE id='$id'"
    );

    header("Location: admin_reports.php");
}
?>

<form method="POST">

<select name="status">

<option>Pending</option>
<option>Investigating</option>
<option>Resolved</option>

</select>

<br><br>

<button name="update">
    Update Status
</button>

</form>