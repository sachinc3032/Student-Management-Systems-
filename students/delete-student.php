<?php

include "../config/database.php";

$id = $_GET['id'];

$query = "DELETE FROM students WHERE id='$id'";

mysqli_query($conn,$query);

header("Location: students-list.php");

?>