<?php 
	include("db.php");
		$customer_id = 0;
		if(!empty($_COOKIE['customer_id'])){ $customer_id =  $_COOKIE['customer_id']; }
		if(isset($_GET['view_course']))
		{
		 	$course_id=$_GET['view_course'];
		 	$fetch_pro=$con->prepare("select * from tbl_courses where course_id='$course_id' and customer_id='$customer_id'");
			$fetch_pro->setFetchMode(PDO:: FETCH_ASSOC);
			$fetch_pro->execute();
			$row=$fetch_pro->fetch();
			// 
			$fetch_coruse=$con->prepare("select * from tbl_register_course where course_id='".$row['course_id']."'");
					$fetch_coruse->setFetchMode(PDO:: FETCH_ASSOC);
					$fetch_coruse->execute();

			if($fetch_pro->rowCount() > 0 && $fetch_coruse->rowCount() > 0)
			{
			}else{
				echo "<script>window.open('view_registered_course.php','_self')</script>";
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
	<link href="https://cdn.jsdelivr.net/npm/remixicon@2.2.0/fonts/remixicon.css" rel="stylesheet">

	<style type="text/css">
		body{background: #ccc;}
	</style>
</head>
<body>
	<?php include("navbar.php"); ?>
	<div class="container-fluid shadow-lg" style="margin-top: 1%;background: #fff;width: 99%;padding: 50px;border-radius: 5px;border: 1px solid #ccc;margin-bottom:30px;min-height: 550px;">
		<?php 
    				$fetch_count=$con->prepare("select count(CASE WHEN course_status = 'COMPLETED' THEN 1 else null end)as Completed,count(CASE WHEN course_status = 'PEDNING' THEN 1 else null end)as Pedning,count(*) as total from tbl_register_course where course_id='".$row['course_id']."' GROUP BY course_id");
					$fetch_count->setFetchMode(PDO:: FETCH_ASSOC);
					$fetch_count->execute();
					$row_my=$fetch_count->fetch();
    			?>
		<center><h2 >View Registred Course Details - <span><?php echo $row['course_name']; ?></span><span class="float-right"><span class="badge bg-danger"> Total Pending - <?php echo $row_my['Pedning']; ?></span> <span class="badge bg-success">Total Completed - <?php echo $row_my['Completed']; ?></span></span></h2></center>
		<br>
		<table id="myTable">
    <thead>
        <tr>
            <th>Employee Name</th>
            <th>Status</th>
            <th>Date of Registred</th>
            <th>feedback_given</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>	
    	<?php
    	 while($row_my=$fetch_coruse->fetch()): ?>
    		<tr>
    			<?php 
    			$user_name=$con->prepare("select user_name,employee_id,customer_id from tbl_logins where customer_id='".$row_my['customer_id']."'");
				$user_name->setFetchMode(PDO:: FETCH_ASSOC);
				$user_name->execute();
				$row_user_name=$user_name->fetch();
    			?>
    			<td><a href="single_employe_view.php?view_emp=<?php echo $row_user_name['customer_id']; ?>"><?php echo $row_user_name['employee_id']." - ".$row_user_name['user_name']; ?></td>

    			<td><?php echo $row_my['date_of_registered']; ?></td>
    			<td><span class="badge <?php if($row_my['course_status'] =='PENDING'){ echo"bg-danger"; }else{ echo"bg-success"; } ?>"><?php echo $row_my['course_status']; ?></td>
    			<td><?php echo $row_my['feedback_given']; ?></td>
    			<td><a href="register_course.php?edit_emp=<?php echo $row_my['register_id']; ?>" class="btn btn-primary"><i class="ri-edit-line" style="font-weight: bold;"></i> Edit</a></td>
    			 <?php if(isset($_COOKIE['role']) && ($_COOKIE['role'] == "admin"))
        		{ ?>
    			<td><a href="register_course.php?delete_emp=<?php echo $row_my['register_id']."&course_view=".$row_my['course_id']; ?>" class="btn btn-danger"><i class="ri-delete-bin-2-line" style="color:#fff;font-weight: bold;"></i> Delete</a></td> 
    			<?php } ?>
    		</tr>
      	<?php endwhile; ?>
    </tbody>
</table>
	</div>
</body>
</html>
<!-- datatable -->
        <link rel="stylesheet" href="//cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css" />
        <!-- datatable end -->
<script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>

        <script src="//cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
<script type="text/javascript">
  $(document).ready( function () {
    $('#myTable').DataTable();
} );
</script>
