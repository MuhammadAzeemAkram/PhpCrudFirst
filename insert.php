<?php

include 'db.php';

if(isset($_POST['add_students']))
{
    $rollno = $_POST['rollno'];
    $name = $_POST['name'];
    $class = $_POST['class'];
    $email = $_POST['email'];

    $query = "INSERT INTO `student_data`
    (`rollno`, `name`, `class`, `email`)
    VALUES
    ('$rollno', '$name', '$class', '$email')";

    $result = mysqli_query($conn, $query);

    if(!$result)
    {
        die("Query Failed");
    }
    else
    {
        header('location:index.php');
    }
}

?>