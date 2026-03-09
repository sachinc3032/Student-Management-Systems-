<?php 
include "includes/header.php"; 
include "includes/sidebar.php"; 
include "config/database.php";

/* total students count */
$query = "SELECT COUNT(*) as total FROM students";
$result = mysqli_query($conn,$query);
$row = mysqli_fetch_assoc($result);
$total_students = $row['total'];
?>

<div class="container-fluid">

<h3 class="mb-4 fw-bold">Dashboard</h3>

<div class="row g-4">

<!-- Total Students -->
<div class="col-md-4">

<div class="card dashboard-card card-blue">

<div class="card-body text-center">

<div class="icon-circle">
<i class="fas fa-user-graduate"></i>
</div>

<h5 class="mt-2">Total Students</h5>

<h2 class="display-5 fw-bold"><?php echo $total_students; ?></h2>

</div>

</div>

</div>

<!-- Add Student -->
<div class="col-md-4">

<div class="card dashboard-card card-green">

<div class="card-body text-center">

<div class="icon-circle">
<i class="fas fa-user-plus"></i>
</div>

<h5 class="mt-2">Add Student</h5>

<a href="students/add-student.php" class="btn btn-light mt-3 px-4">
Add Now
</a>

</div>

</div>

</div>

<!-- Student List -->
<div class="col-md-4">

<div class="card dashboard-card card-orange">

<div class="card-body text-center">

<div class="icon-circle">
<i class="fas fa-list"></i>
</div>

<h5 class="mt-2">Student List</h5>

<a href="students/students-list.php" class="btn btn-dark mt-3 px-4">
View List
</a>

</div>

</div>

</div>

</div>

</div>

<?php include "includes/footer.php"; ?>