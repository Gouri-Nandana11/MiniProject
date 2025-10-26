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
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="text" name="txt_email" id="txt_email" /></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><label for="txt_password"></label>
      <input type="password" name="txt_password" id="txt_password" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_login" id="btn_login" value="Login" /></td>
    </tr>
  </table>
</form>
</body>
</html>