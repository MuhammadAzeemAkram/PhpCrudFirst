<div class="modal fade" id="updateModal<?php echo $row['rollno']; ?>">

<div class="modal-dialog">

<div class="modal-content">

<form action="update_data.php" method="post">

<div class="modal-header">

<h5 class="modal-title">update data</h5>



</div>

<div class="modal-body">

<div class="form-group">

<label>RollNo</label>

<input type="text"
name="rollno"
class="form-control"
value="<?php echo $row['rollno']; ?>">

</div>
<input type="hidden"
name="old_rollno"
value="<?php echo $row['rollno']; ?>">

<div class="form-group">

<label>Name</label>

<input type="text"
name="name"
class="form-control">

</div>

<div class="form-group">

<label>Class</label>

<input type="text"
name="class"
class="form-control">

</div>

<div class="form-group">

<label>Email</label>

<input type="text"
name="email"
class="form-control">

</div>

</div>

<div class="modal-footer">
    <button type="button"
        class="btn btn-secondary"
        data-bs-dismiss="modal">

        Close

        </button>

<input type="submit"
class="btn btn-primary"
name="update_students"
value="UPDATE"


</div>

</form>

</div>

</div>

</div>