<?php
include "../config/database.php";
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

<h3 class="fw-bold">Students List</h3>

<a href="add-student.php" class="btn btn-success">
<i class="fa fa-user-plus"></i> Add Student
</a>

</div>

<!-- Search Bar -->

<div class="mb-3">
<input type="text" id="searchInput" class="form-control"
placeholder="Search student...">
</div>

<div class="card shadow-sm">

<div class="card-body">

<div class="table-responsive">

<table class="table table-hover align-middle" id="studentsTable">

<thead class="table-dark">

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Course</th>
<th>Action</th>
</tr>

</thead>

<tbody>

<?php

$query = "SELECT * FROM students";
$result = mysqli_query($conn,$query);

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>
<i class="fa fa-user text-primary me-2"></i>
<?php echo $row['name']; ?>
</td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td>
<span class="badge bg-info text-dark">
<?php echo $row['course']; ?>
</span>
</td>

<td>

<a href="edit-student.php?id=<?php echo $row['id']; ?>"
class="btn btn-primary btn-sm">
<i class="fa fa-edit"></i>
</a>

<a href="delete-student.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this student?')">
<i class="fa fa-trash"></i>
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<!-- Search Script -->

<script>

document.getElementById("searchInput").addEventListener("keyup", function() {

let filter = this.value.toLowerCase();

let rows = document.querySelectorAll("#studentsTable tbody tr");

rows.forEach(function(row){

let text = row.textContent.toLowerCase();

row.style.display = text.includes(filter) ? "" : "none";

});

});

</script>

<?php include "../includes/footer.php"; ?>