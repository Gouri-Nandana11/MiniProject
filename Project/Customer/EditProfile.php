<?php
ob_start();
include("Head.php");
?>

<?php
include("../Assets/Connection/Connection.php");


if(isset($_POST["btn_submit"]))
 {
	 $name=$_POST["txt_name"];
	  $email=$_POST["txt_email"];
      $contact=$_POST["txt_contact"];
	  $address=$_POST["txt_address"];
	  $updQry="update tbl_customer SET customer_name='".$name."',customer_email='".$email."',customer_contact='".$contact."',customer_address='".$address."' where customer_id=".$_SESSION['uid'];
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
	  
$SelQry="select * from tbl_customer u inner join tbl_place p on u.place_id=p.place_id inner join tbl_district d on p.district_id=d.district_id where customer_id=".$_SESSION['uid'];
$result=$con->query($SelQry);
$row=$result->fetch_assoc();
?>




<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Edit Profile</title>
</head>

<>
<div class="container mt-5">
    <h2 class="text-center">Edit Profile</h2>
    <form id="form1" name="form1" method="post" action="">
        <div class="form-group">
            <label for="txt_name">Name</label>
            <input type="text" class="form-control" name="txt_name" id="txt_name" value="<?php echo htmlspecialchars($row['customer_name']); ?>" required />
        </div>
        
        <div class="form-group">
            <label for="txt_email">Email</label>
            <input type="email" class="form-control" name="txt_email" id="txt_email" value="<?php echo htmlspecialchars($row['customer_email']); ?>" required />
        </div>
        
        <div class="form-group">
            <label for="txt_contact">Contact</label>
            <input type="text" class="form-control" name="txt_contact" id="txt_contact" value="<?php echo htmlspecialchars($row['customer_contact']); ?>" required />
        </div>
        
        <div class="form-group">
            <label for="txt_address">Address</label>
            <textarea class="form-control" name="txt_address" id="txt_address" rows="4" required><?php echo htmlspecialchars($row['customer_address']); ?></textarea>
        </div>
        
        <button type="submit" name="btn_submit" class="btn btn-primary btn-block">Update</button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>



</body>
</html>
<?php
                                                 include("Foot.php");
                                                 ob_flush();
                                                 ?>
