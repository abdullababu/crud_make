<?php include('dbcon.php'); ?>
<?php include('header.php'); ?>

<?php 


if(isset($_GET['id'])){
	$id = $_GET['id'];
}

$query = "SELECT * FROM `students` WHERE `id` = '$id'";
$result = mysqli_query($connection, $query);

if(!$result){
	die("connection die". mysqli_connect_error($connection));
}
else{
	$row = mysqli_fetch_assoc($result);
}


if(isset($_POST['update_data'])){
	$fname = $_POST['f_name'];
	$lname = $_POST['l_name'];
	$age = $_POST['age'];


	$query = "UPDATE `students` SET `first_name` = '$fname', `last_name` = '$lname', `age` = '$age', `updated_at` = CURRENT_TIMESTAMP WHERE `id` = '$id'";

	$result = mysqli_query($connection, $query);

	if(!$result){
		die("connection die". mysqli_connection_error($connection));
	}
	else{
		header('location:index.php?update_msg=You have been update the data successfully!');
	}
}


 ?>
 		<form action="" method="post">
			<div class="form-group">
        		<label for="f-name">First Name</label>
        		<input type="text" id="f-name" name="f_name" class="form-control" value="<?php echo $row['first_name']; ?>">
        	</div>
        	<div class="form-group">
        		<label for="l-name">Last Name</label>
        		<input type="text" id="l-name" name="l_name" class="form-control" value="<?php echo $row['last_name']; ?>">
        	</div>
        	<div class="form-group">
        		<label for="age">Age</label>
        		<input type="text" id="age" name="age" class="form-control" value="<?php echo $row['age']; ?>">
        	</div>
        	<br>
        	<input type="submit" class="btn btn-success" name="update_data" value="UPDATE">
        </form>


