<?php

include('db.php');

if(isset($_GET['id']))
{
    $rollno = $_GET['id'];

    $query = "DELETE FROM student_data WHERE rollno='$rollno'";

    $result = mysqli_query($conn,$query);

    if(!$result)
    {
        die(mysqli_error($conn));
    }
    else
    {
        header('location:index.php');
    }
}

?>