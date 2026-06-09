<?php
$conn=mysqli_connect(
    "localhost",
    "root",
    "",
    "crime_reporting_db"
);
if(!$conn){
    die("connection failed");
}
?>