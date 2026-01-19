<?php 
	include("db.php");
		$customer_id = 0;
		if(!empty($_COOKIE['customer_id'])){ $customer_id =  $_COOKIE['customer_id']; }
		$fetch_pro=$con->prepare("select * from tbl_courses where customer_id in($customer_id)");
		
		$fetch_pro->setFetchMode(PDO:: FETCH_ASSOC);
		 
		$fetch_pro->execute();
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
		<center><h2 >View All Course Here </h2></center>
		<br>
		<table id="myTable">
    <thead>
        <tr>
            <th>Course Name</th>
            <th>No. of Credits</th>
            <th>Date of Course</th>
            <th>Course Description</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>	
    	<?php while($row=$fetch_pro->fetch()): ?>
    		<tr>
    			
    			<td><?php echo $row['course_name']; ?></td>
    			<td><?php echo $row['credits_for_course']; ?></td>
    			<td><?php echo date('d-F-Y',strtotime($row['date_of_course'])); ?></td>
    			<td><?php echo $row['course_description']; ?></td>
    			<td><a href="add_course.php?edit_emp=<?php echo $row['course_id']; ?>" class="btn btn-primary"><i class="ri-edit-line" style="font-weight: bold;"></i> Edit</a></td>
    			 <?php if(isset($_COOKIE['role']) && ($_COOKIE['role'] == "admin"))
        { ?>
    			<td><a href="add_course.php?delete_emp=<?php echo $row['course_id']; ?>" class="btn btn-danger"><i class="ri-delete-bin-2-line" style="color:#fff;font-weight: bold;"></i> Delete</a></td> 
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
