<?php

include('db.php');

if(isset($_POST['update_students']))
{
    $old_rollno = $_POST['old_rollno'];
    $rollno = $_POST['rollno'];
    $name = $_POST['name'];
    $class = $_POST['class'];
    $email = $_POST['email'];

    $query = "UPDATE student_data SET

    rollno='$rollno',
    name='$name',
    class='$class',
    email='$email'

    WHERE rollno='$old_rollno'";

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