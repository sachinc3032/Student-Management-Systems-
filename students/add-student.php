<?php
include "../config/database.php";

if(isset($_POST['submit'])){

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$course = $_POST['course'];
$address = $_POST['address'];

$query = "INSERT INTO students(name,email,phone,course,address)
VALUES('$name','$email','$phone','$course','$address')";

mysqli_query($conn,$query);

header("Location: students-list.php");

}
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>

<h3>Add Student</h3>

<form method="post">

<input type="text" name="name" class="form-control mb-3" placeholder="Student Name">

<input type="email" name="email" class="form-control mb-3" placeholder="Email">

<input type="text" name="phone" class="form-control mb-3" placeholder="Phone">

<input type="text" name="course" class="form-control mb-3" placeholder="Course">

<textarea name="address" class="form-control mb-3" placeholder="Address"></textarea>

<button name="submit" class="btn btn-primary">Add Student</button>

</form>

<?php include "../includes/footer.php"; ?>