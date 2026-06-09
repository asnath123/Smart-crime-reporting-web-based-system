<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['submit'])){

    $user_id = $_SESSION['user_id'];
    $crime_type = $_POST['crime_type'];
    $location = $_POST['location'];
    $description = $_POST['description'];

    $sql = "INSERT INTO crime_reports
            (user_id,crime_type,location,description)
            VALUES
            ('$user_id','$crime_type','$location','$description')";

    mysqli_query($conn,$sql);

    $report_id = mysqli_insert_id($conn);

    $file = $_FILES['evidence']['name'];

    if($file != ""){

        move_uploaded_file(
            $_FILES['evidence']['tmp_name'],
            "uploads/".$file
        );

        mysqli_query(
            $conn,
            "INSERT INTO evidence(report_id,file_name)
             VALUES('$report_id','$file')"
        );
    }

    echo "<h3 style='color:green'>Crime Report Submitted Successfully</h3>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Report Crime</title>

<style>

body{
    background:#f4f6f9;
    font-family:Arial;
}

.container{
    width:500px;
    margin:auto;
    background:white;
    padding:20px;
    border-radius:10px;
    margin-top:30px;
}

h2{
    color:#1e3a8a;
    text-align:center;
}

input,textarea{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:15px;
}

button{
    background:#2563eb;
    color:white;
    border:none;
    padding:10px 20px;
    cursor:pointer;
}

button:hover{
    background:#1d4ed8;
}

</style>

</head>

<body>

<div class="container">

<h2>Report Crime</h2>

<form method="POST" enctype="multipart/form-data">

<label>Crime Type</label>
<input type="file" name="evidence" id="evidence">
<br>
<img id="preview" width="200" style="display none;">

<label>Location</label>
<input type="text" name="location" required>

<label>Description</label>
<textarea name="description" required></textarea>

<label>Upload Evidence</label>
<input type="file" name="evidence">

<button name="submit">
Submit Report
</button>

</form>
<script>
    document. getElementById("evidence")
    .onchange=function(event){
        let file=event.target.files[0];
        if(file){
            document
            .getElementById("preview")
            .src=URL .createObjectURL(file);
            document
            .getElementById("preview")
            .style.display ="block";
        }
    }

</div>
<div style="margin-bottom:20px;">

<a href="dashboard.php"
style="background:#2563eb;color:white;padding:10px;text-decoration:none;border-radius:5px;">
Dashboard
</a>

<a href="logout.php"
style="background:red;color:white;padding:10px;text-decoration:none;border-radius:5px;">
Logout
</a>

</div>

</body>
</html>