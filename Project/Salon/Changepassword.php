<?php
ob_start();
include("Head.php");
?>
<?php
include("../Assets/Connection/Connection.php");




if(isset($_POST['btn_submit'])){
	$salonid=$_SESSION['sid'];
	$selQry="select * from tbl_salon where salon_id=".$salonid;
	$result=$con->query($selQry);
	$data=$result->fetch_assoc();
	$dbPass=$data['salon_pass'];
	$oldpass=$_POST["txt_pass"];
	$newpass=$_POST["txt_password"];
	$repass=$_POST['txt_pass2'];
	
	if($dbPass==$oldpass)
	{
		if($newpass==$repass)
		{
		 
				$updQry="update tbl_salon SET salon_pass='".$newpass."' where salon_id=".$_SESSION['sid'];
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
<div class="container mt-5">
    <h2 class="text-center">Change Password</h2>
    <form action="" method="post">
        <div class="form-group">
            <label for="txt_pass">Old Password</label>
            <input type="password" class="form-control" name="txt_pass" id="txt_pass" required />
        </div>
        <div class="form-group">
            <label for="txt_password">New Password</label>
            <input type="password" class="form-control" name="txt_password" id="txt_password" required />
        </div>
        <div class="form-group">
            <label for="txt_pass2">Re-Type Password</label>
            <input type="password" class="form-control" name="txt_pass2" id="txt_pass2" required />
        </div>
        <div class="text-center">
            <button type="submit" name="btn_submit" class="btn btn-primary">Change Password</button>
            <button type="button" class="btn btn-secondary" onclick="window.location.href='your_cancel_link_here';">Cancel</button>
        </div>
    </form>
</div>+

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>



</body>
</html>
<?php
                                                 include("Foot.php");
                                                 ob_flush();
                                                 ?>