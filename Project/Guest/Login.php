<?php
include("../Assets/Connection/Connection.php");
session_start();
 if(isset($_POST["btn_login"]))
 {
	 $email=$_POST["txt_email"];
      $password=$_POST["txt_password"];
	  
	  $selUser="select * from tbl_customer where customer_email='".$email."' and customer_pass='".$password."'";
	   $selAdmin="select * from tbl_admin where admin_email='".$email."' and admin_password='".$password."'";
	  $selSeller="select * from tbl_salon where salon_email='".$email."' and salon_pass='".$password."'";
	  
	  $resUser=$con->query($selUser);
	   $resAdmin=$con->query($selAdmin);
	 $resSeller=$con->query($selSeller);
	 
	  if($userData=$resUser->fetch_assoc())
	  {
		   $_SESSION['uid']=$userData['customer_id'];
		  $_SESSION['uname']=$userData['customer_name'];
		  header("location:../Customer/HomePage.php");
	  }
	  else if($adminData=$resAdmin->fetch_assoc())
	  {
		  $_SESSION['aid']=$adminData['admin_id'];
		  $_SESSION['aname']=$adminData['admin_name'];
		  header("location:../Admin/HomePage.php");
	  }
	  else if($sellerData=$resSeller->fetch_assoc())
	  {
		  if($sellerData["salon_vstatus"]==0){
			  ?>
			  <script>
			  alert("Not verified");
			  </script>
			  <?php
              }
			  else  if($sellerData["salon_vstatus"]==1)
			  {
		  
		   $_SESSION['sid']=$sellerData['salon_id'];
		  $_SESSION['sname']=$sellerData['salon_name'];
		  header("location:../Salon/HomePage.php");
	  }
	  else{
		  ?>
		 <script>
			  alert("rejected");
			  </script>  
	  
	  <?php
	  }
	  }
	  else
	 {
		?>
        	<script>
			alert('Invalid Credential')
			</script>
        <?php  
	  }
 }
?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../Assets/Templates/Login/fonts/icomoon/style.css">

    <link rel="stylesheet" href="../Assets/Templates/Login/css/owl.carousel.min.css">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../Assets/Templates/Login/css/bootstrap.min.css">
    
    <!-- Style -->
    <link rel="stylesheet" href="../Assets/Templates/Login/css/style.css">

    <title>Login #2</title>
  </head>
  <body>
  

  <div class="d-lg-flex half">
    <div class="bg order-1 order-md-2" style="background-image: url('../Assets/Templates/Login/images/log.jpeg');"></div>
    <div class="contents order-2 order-md-1">

      <div class="container">
        <div class="row align-items-center justify-content-center">
          <div class="col-md-7">
            <h3>Login to <strong>Merika</strong></h3>
            <p class="mb-4"></p>
            <form  method="post">
              <div class="form-group first">
                <label for="username">Username</label>
                <input type="email" name="txt_email" class="form-control" placeholder="your-email@gmail.com" id="username">
              </div>
              <div class="form-group last mb-3">
                <label for="password">Password</label>
                <input type="password" name="txt_password" class="form-control" placeholder="Your Password" id="password">
              </div>
              
              <div class="d-flex mb-5 align-items-center">
                
                <span class="ml-auto"><a href="ForgetPassword.php" class="forgot-pass">Forgot Password</a></span> 
              </div>

              <input type="submit" name="btn_login" value="Log In"  style="background:#ede8d0;color:black;" class="btn btn-block ">

            </form>
          </div>
        </div>
      </div>
    </div>

    
  </div>
    
    

    <script src="../Assets/Templates/Login/js/jquery-3.3.1.min.js"></script>
    <script src="../Assets/Templates/Login/js/popper.min.js"></script>
    <script src="../Assets/Templates/Login/js/bootstrap.min.js"></script>
    <script src="../Assets/Templates/Login/js/main.js"></script>
  </body>
</html>