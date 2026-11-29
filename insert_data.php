<?php include('dbcon.php'); ?>



<?php 


if(isset($_POST['add_students'])){
	$fname = $_POST['f_name'];
	$lname = $_POST['l_name'];
	$age = $_POST['age'];
}

if($fname === "" || empty($fname)){
	header('location:index.php?msg=You should fill in the first name!');
	exit();
}

$query = "INSERT INTO `students` (`first_name`, `last_name`, `age`, `created_at`) VALUES ('$fname', '$lname', '$age', CURRENT_TIMESTAMP)";

$result = mysqli_query($connection, $query);

if(!$result){
	die("connection die". mysqli_connect_error($connection));
}
else{
	header('location:index.php?msg_insert=You have been inserted the data successfully!');
}

 ?>