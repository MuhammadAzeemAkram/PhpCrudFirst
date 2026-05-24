<?php include("header.php"); ?>
<?php include("db.php"); ?>
<div class="box1">
<h2>Student Data</h2>
<button type="button" class="btn btn-primary"
data-bs-toggle="modal"
data-bs-target="#exampleModal">Add Students</button>
</div>

<table class="table table-hover table-bordered table-striped">
    <thead>
        <tr>
            <th>Rollno</th>
            <th>Name</th>
            <th>Class</th>
            <th>Email</th>
            <th>Update</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>

        <?php

        $query = "SELECT * FROM `student_data`";

        $result = mysqli_query($conn, $query);

        if(!$result)
        {
            die("Query Failed: " . mysqli_error($conn));
        }
        else
        {
            while($row = mysqli_fetch_assoc($result))
            {
                ?>

                <tr>
                    <td><?php echo $row['rollno']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['class']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><button type="button"class="btn btn-success"data-bs-toggle="modal"data-bs-target="#updateModal<?php echo $row['rollno']; ?>">update</button>
                    <?php include('update_modal.php'); ?>
                    
                    </td>
                    <td>
                    <a href="delete_data.php?id=<?php echo $row['rollno']; ?>"
                    class="btn btn-danger"
                    onclick="return confirm('Are you really  want to delete?')">
                    Delete
                    </a>
                    </td>
                    </tr>

                <?php
            }
        }

        ?>

    </tbody>
</table>


<?php include("insert_modal.php"); ?>
<?php include("footer.php"); ?>