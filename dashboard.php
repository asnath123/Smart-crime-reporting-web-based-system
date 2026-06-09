<?php
session_start();
include 'db.php';

$total = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM crime_reports")
);

$pending = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM crime_reports WHERE status='Pending'")
);

$investigating = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM crime_reports WHERE status='Investigating'")
);

$resolved = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM crime_reports WHERE status='Resolved'")
);
?>



<!DOCTYPE html>
<html>
<head>
    <title>Dashboard
        <link rel="stylesheet" href="style.css">
    </title>

    <style>

        body{
            font-family: Arial, sans-serif;
            background:#f4f6f9;
            margin:0;
        }

        .header{
            background:#1e3a8a;
            color:white;
            padding:20px;
            text-align:center;
        }

        .container{
            padding:30px;
        }

        .card{
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

        a{
            text-decoration:none;
            color:white;
            background:#2563eb;
            padding:10px 15px;
            border-radius:5px;
            display:inline-block;
            margin:5px;
        }

        a:hover{
            background:#1d4ed8;
        }

    </style>

</head>

<body>

<div class="header">
    <h1>Smart Crime Reporting System</h1>
</div>

<div class="container">

    <div class="card">

        <h2>
            Welcome
            <?php echo $_SESSION['fullname']; ?>
        </h2>
        <div class="cards">

<div class="card">
<h3>Total Reports</h3>
<h1><?php echo $total; ?></h1>
</div>

<div class="card">
<h3>Pending</h3>
<h1><?php echo $pending; ?></h1>
</div>

<div class="card">
<h3>Investigating</h3>
<h1><?php echo $investigating; ?></h1>
</div>

<div class="card">
<h3>Resolved</h3>
<h1><?php echo $resolved; ?></h1>
</div>

</div>

        <a href="report_crime.php">
            Report Crime
        </a>

        <a href="view_reports.php">
            View My Reports
        </a>

        <a href="admin_reports.php">
            Manage Reports
        </a>

        <a href="logout.php">
            Logout
        </a>

    </div>

</div>

</body>
</html>