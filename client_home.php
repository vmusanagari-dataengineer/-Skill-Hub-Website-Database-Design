<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Skill hub</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
	<?php include("navbar.php"); ?>
	<div class="container-fluid shadow-lg" style="margin-top: 1%;background: #fff;width: 99%;padding: 50px;border-radius: 5px;border: 1px solid #ccc;margin-bottom:30px;min-height: 550px;">
		<center><h2 >Welcome To Client Login - <?php if(isset($_COOKIE['user_name'])){ echo $_COOKIE['user_name']; } ?> </h2></center>
		<br>
		<div class="row">
			<div class="col-md-4 mt-4 mb-4">
				<center><a href="add_client.php" class="btn btn-warning">Add Client</a></center>
			</div>
			<div class="col-md-4 mt-4 mb-4">
				<center><a href="view_client.php" class="btn btn-warning">View Client</a></center>
			</div>
			<div class="col-md-4 mt-4 mb-4">
				<center><a href="add_course_client.php" class="btn btn-danger">Add Course</a></center>
			</div>
			<div class="col-md-4 mt-4 mb-4">
				<center><a href="view_course_client.php" class="btn btn-danger">View Course</a></center>
			</div>
			<div class="col-md-4 mt-4 mb-4">
				<center><a href="register_course_client.php" class="btn btn-danger">Register Course</a></center>
			</div>
			<div class="col-md-4 mt-4 mb-4">
				<center><a href="view_registered_course_client.php" class="btn btn-danger">View Register Course</a></center>
			</div>
		</div>
		<?php 
		// include("db.php");
		// 	$userlogin=$con->prepare("select * from tbl_logins where customer_id = 1");
		// 	$userlogin->execute();
		// 	$get_value = $userlogin->fetch();
		// 	echo $get_value["customer_id"];
		// 	print_r($get_value);
			// $row_check=$userlogin->rowCount();

		?>
		
	</div>
</body>
</html>
