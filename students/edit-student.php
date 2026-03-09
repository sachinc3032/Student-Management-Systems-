<?php
include "../config/database.php";

$id = $_GET['id'];

$query = "SELECT * FROM students WHERE id='$id'";
$result = mysqli_query($conn,$query);

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$course = $_POST['course'];
$address = $_POST['address'];

$update = "UPDATE students SET

name='$name',
email='$email',
phone='$phone',
course='$course',
address='$address'

WHERE id='$id'";

mysqli_query($conn,$update);

header("Location: students-list.php");

}
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>

<h3>Edit Student</h3>

<form method="post">

<input type="text" name="name" class="form-control mb-3"
value="<?php echo $row['name']; ?>">

<input type="email" name="email" class="form-control mb-3"
value="<?php echo $row['email']; ?>">

<input type="text" name="phone" class="form-control mb-3"
value="<?php echo $row['phone']; ?>">

<input type="text" name="course" class="form-control mb-3"
value="<?php echo $row['course']; ?>">

<textarea name="address" class="form-control mb-3">
<?php echo $row['address']; ?>
</textarea>

<button name="update" class="btn btn-primary">
Update Student
</button>

</form>

<?php include "../includes/footer.php"; ?>