<?php
session_start();
include 'db.php';

$result = mysqli_query(
    $conn,
    "SELECT crime_reports.*, users.fullname
     FROM crime_reports
     JOIN users ON crime_reports.user_id = users.id"
);
?>

<h2>All Crime Reports
    <link rel="stylesheet" href="style.css">
</h2>

<table border="1">

<tr>
    <th>ID</th>
    <th>Citizen</th>
    <th>Crime Type</th>
    <th>Location</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['fullname']; ?></td>
    <td><?php echo $row['crime_type']; ?></td>
    <td><?php echo $row['location']; ?></td>
    <td><?php echo $row['status']; ?></td>
    <td>
        <a href="update_status.php?id=<?php echo $row['id']; ?>">
            Update
        </a>
    </td>
</tr>

<?php } ?>

</table>