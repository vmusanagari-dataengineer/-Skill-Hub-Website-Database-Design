<?php include("db.php");
		 $customer_id = 0;
		if(!empty($_COOKIE['customer_id'])){ $customer_id =  $_COOKIE['customer_id']; }
		if(isset($_GET['edit_emp']))
		{
		 	$course_id=$_GET['edit_emp'];
		 	$fetch_cat_name=$con->prepare("select * from tbl_courses where course_id='$course_id' and customer_id='$customer_id'");
			$fetch_cat_name->setFetchMode(PDO:: FETCH_ASSOC);
			$fetch_cat_name->execute();
			$row=$fetch_cat_name->fetch();
		}
		if(isset($_GET['delete_emp']))
		{
		 	$course_id=$_GET['delete_emp'];
			$delete_cat=$con->prepare("delete from tbl_courses where course_id='$course_id' and customer_id='$customer_id'");
			if($delete_cat->execute())
			{
				echo "<script>alert('Course deleted successfully!!!')</script>";
				
				echo "<script>window.open('view_course_client.php','_self')</script>";
			}
		}

			?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Skill hub</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
	<style type="text/css">
		body{background: #ccc;}
	</style>
</head>
<body>
	<?php include("navbar.php"); ?>
	<div class="container-fluid shadow-lg" style="margin-top: 1%;background: #fff;width: 99%;padding: 50px;border-radius: 5px;border: 1px solid #ccc;margin-bottom:30px;min-height: 550px;">
		<center><h2 ><?php if(!empty($row)){ echo"Edit"; }else{echo"Add"; } ?> Course Here </h2></center>
		<br>
		<form method="post" enctype="multipart/form-data">
			<input type="hidden" name="course_id_hidden" <?php if(!empty($row)){ echo"value='".$row['course_id']."'"; }else{ echo"value='0'"; } ?>>
			
		<div class="row">
			<div class="col-md-12">
				<div class="mb-3">
				  <label  class="form-label">Course Name</label>
				  <input type="text" class="form-control" name="course_name" required <?php if(!empty($row)){ echo"value='".$row['course_name']."'"; } ?>>
				</div>
			</div>
			<div class="col-md-12">
				<div class="mb-3">
				  <label  class="form-label">Course Descriptions</label>
				  <textarea class="form-control" rows="4" name="course_description" required><?php if(!empty($row)){ echo $row['course_description']; } ?></textarea>
				</div>
			</div>
			<div class="col-md-6">
				<div class="mb-3">
				  <label  class="form-label">Credit for the course</label>
				  <input type="text" class="form-control" name="credits_for_course" required <?php if(!empty($row)){ echo"value='".$row['credits_for_course']."'"; } ?>>
				</div>
			</div>
			<div class="col-md-6">
				<div class="mb-3">
				  <label  class="form-label">Date of Course</label>
				  <input type="date" class="form-control" name="date_of_course" required <?php if(!empty($row)){ echo"value='".$row['date_of_course']."'"; }else { ?>min="<?php echo date("Y-m-d"); ?>" <?php } ?> >
				</div>
			</div>
			<div class="col-md-12 mt-4">
				<center><div class="mb-3"><input type="submit" name="add_course" class="btn btn-danger"></div></center>
			</div>
		</div>
		</form>
	</div>
</body>
</html>
<?php
	if(isset($_POST['add_course']))
	{
		include("db.php");
		
		$course_id_hidden=$_POST['course_id_hidden'];

		$course_name=$_POST['course_name'];
		$course_description=$_POST['course_description'];
		$credits_for_course=$_POST['credits_for_course'];
		$date_of_course=$_POST['date_of_course'];
		$fetch_cat=$con->prepare("select * from tbl_courses where course_name ='$course_name'");
		$fetch_cat->execute();
		$row_check=$fetch_cat->rowCount();
		if($row_check > 0 && $course_id_hidden == 0){
			echo "<script>alert('Course Name Already Exist')</script>";

		}else{
		if($course_id_hidden > 0)
		{
			$add_cat=$con->prepare("update tbl_courses set course_name='$course_name',course_description='$course_description',credits_for_course='$credits_for_course',date_of_course='$date_of_course' where course_id='$course_id_hidden'");
			
			if($add_cat->execute())
			{
				echo "<script>alert('Course Updated successfully')</script>";
			}
			else
			{
				echo "<script>alert('Course Not Updated successfully')</script>";
			}

		}else{
			$add_cat=$con->prepare("insert into tbl_courses
			(course_name,course_description,credits_for_course,date_of_course,customer_id)
			values
			('$course_name','$course_description','$credits_for_course','$date_of_course','$customer_id')");
			
			if($add_cat->execute())
			{
				echo "<script>alert('Course Added successfully')</script>";
			}
			else
			{
				echo "<script>alert('Course Not Added successfully')</script>";
			}
		}
	}
		echo "<script>window.open('view_course_client.php','_self')</script>";
	}
?>