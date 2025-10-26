<?php
ob_start();
include("Head.php");
?>

<?php
include("../Assets/Connection/Connection.php");
session_start();

if(isset($_POST['btn_submit'])){
	$customerid=$_SESSION['uid'];
	$selQry="select * from tbl_customer where customer_id=".$customerid;
	$result=$con->query($selQry);
	$data=$result->fetch_assoc();
	$dbPass=$data['customer_pass'];
	$oldpass=$_POST["txt_pass"];
	$newpass=$_POST["txt_password"];
	$repass=$_POST['txt_pass2'];
	
	if($dbPass==$oldpass)
	{
		if($newpass==$repass)
		{
		 
				$updQry="update tbl_customer SET customer_pass='".$newpass."' where customer_id=".$_SESSION['uid'];
			  if($con->query($updQry))
			  {
				  ?>
				  <script>
				  window.location="Myprofile.php";
				  </script>
				  <?php
			  }
			  else
			  {
				  echo "error";
		 }
	  }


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
<form action="" method="post">
  <table width="200" border="1">
    <tr>
      <td>Old Password</td>
      <td><input name="txt_pass"  id="txt_pass" type="password" /></td>
    </tr>
    <tr>
      <td>New Password</td>
      <td><input name="txt_password" id="txt_password" type="text" /></td>
    </tr>
    <tr>
      <td>Re-Type Password</td>
      <td><label for="txt_pass"></label>
      <input type="text" name="txt_pass2" id="txt_pass2" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Change Password" />
      <input type="submit" name="btn_submit" id="btn_submit" value="Cancel" /></td>

    </tr>
  </table>
</form>
</body>
</html>
<?php
                                                 include("Foot.php");
                                                 ob_flush();
                                                 ?>