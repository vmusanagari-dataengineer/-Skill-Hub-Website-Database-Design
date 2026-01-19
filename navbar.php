<?php ob_start(); ?>
<?php 

  if(isset($_COOKIE['customer_id']) && $_COOKIE['customer_id'] > 0)
  {

  }else{
    echo "<script>window.open('logout.php','_self')</script>";
  }
  $urlArray = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
  $segments = explode('/', $urlArray);
  $numSegments = count($segments); 
  $currentSegment = $segments[$numSegments - 1];

?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Skill hub</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <?php 
        if(isset($_COOKIE['role']) && $_COOKIE['role'] == "manager")
        { ?>
          <li class="nav-item">
          <a class="nav-link <?php if($currentSegment == 'customer_home.php'){ echo"active"; } ?>" aria-current="page" href="client_home.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if($currentSegment == 'add_client.php'){ echo"active"; } ?>" aria-current="page" href="add_client.php">Add Client</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if($currentSegment == 'view_client.php' || $currentSegment == 'single_client_view.php'){ echo"active"; } ?>" aria-current="page" href="view_client.php">View Client</a>
        </li>
        <!-- <li class="nav-item">
          <a class="nav-link <?php //if($currentSegment == 'add_course_client.php'){ echo"active"; } ?>" aria-current="page" href="add_course_client.php">Add Course</a>
        </li> -->
        <li class="nav-item">
          <a class="nav-link <?php if($currentSegment == 'view_course_client.php'){ echo"active"; } ?>" aria-current="page" href="view_course_client.php">View Course</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if($currentSegment == 'register_course_client.php'){ echo"active"; } ?>" aria-current="page" href="register_course_client.php">Register Course</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if($currentSegment == 'view_registered_course_client.php' || $currentSegment == 'single_view_registered_course_client.php'){ echo"active"; } ?>" aria-current="page" href="view_registered_course_client.php">View Register Course</a>
        </li>
        <?php } 
        if(isset($_COOKIE['role']) && $_COOKIE['role'] == "admin")
        { ?>
        <li class="nav-item">
          <a class="nav-link  <?php if($currentSegment == 'admin_home.php'){ echo"active"; } ?>" aria-current="page" href="employee_home.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if($currentSegment == 'add_course.php'){ echo"active"; } ?>" href="add_course.php">Add Cousre</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if($currentSegment == 'view_course.php'){ echo"active"; } ?>" href="view_course.php">View Cousre</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if($currentSegment == 'register_course.php'){ echo"active"; } ?>" aria-current="page" href="register_course.php">Register Course</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if($currentSegment == 'view_registered_course.php' || $currentSegment == 'single_view_registered_course.php'){ echo"active"; } ?>" aria-current="page" href="view_registered_course.php">View Register Course</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if($currentSegment == 'add_employee.php'){ echo"active"; } ?>" href="add_employee.php">Add Employee</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if($currentSegment == 'view_employee.php' || $currentSegment == 'single_employe_view.php'){ echo"active"; } ?>" href="view_employee.php">View Employee</a>
        </li>
        
      <?php } ?>
      
      </ul>
    </div>
    <?php 
    $user_name = "";
            if(isset($_COOKIE['user_name']))
            {
              $user_name = $_COOKIE['user_name'];
            }
    ?>
          <a class="float-right mr-4" href="#" style="    margin-right: 22px;
    color: #fff;
    font-size: 16px;
    text-decoration: none;
    border: 1px solid #fff;
    padding: 5px;
    border-radius: 21px;background: #031519;"><?php echo $user_name; ?></a>
          <a class="float-right btn btn-danger" href="logout.php">LogOut</a>
        
  </div>
</nav>
<style type="text/css">
  h2{color: #ffff;
    background: #0a0c63;
    text-align: left;
    padding: 10px;
    padding-left: 20px;
    font-size: 20px;
    font-weight: bold;border-radius: 5px}
    .active{border-bottom: 1px solid #ccc;}
    h2 > span{color: #70ff0b!important;}
</style>