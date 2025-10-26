<?php
include("../Assets/Connection/Connection.php");
session_start();


	$SelQry="select * from tbl_admin where admin_id=".$_SESSION['aid'];
 	$result=$con->query($SelQry);
 	$row=$result->fetch_assoc();
	if(isset($_POST['btn_change']))
	{
		$old=$_POST['txt_oldpassword'];
		$new=$_POST['txt_newpassword'];
		$retype=$_POST['txt_retypepassword'];
		if($row['admin_password']!=$old)
		{
            ?>
            <script>
                alert( "Incorrect Password")
                </script>
               <?php
		}
		else if($new!=$retype)
		{
            ?>
            <script>
                alert( "Password doesn't match")
                </script>
               <?php
		}
		else
		{
		$upQry="update tbl_adminregister set admin_password='$new' where admin_id=".$_SESSION['aid'];
		if($con->query($upQry))
		{
            ?>
        <script>
			alert( "updated")
            </script>
           <?php
		}
		else
		{
            ?>
            <script>
                alert( "error")
                </script>
               <?php
		}
		}
	}
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="374" border="1">
    <tr>
      <td width="192">Old Password</td>
      <td width="166"><label for="txt_oldpassword"></label>
      <input required type="text" name="txt_oldpassword" id="txt_oldpassword" pattern="(?=.\d)(?=.[a-z])(?=.*[A-Z]).{8,10}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"/></td>
    </tr>
    <tr>
      <td>New Password</td>
      <td><label for="txt_newpassword"></label>
      <input required type="text" name="txt_newpassword" id="txt_newpassword" pattern="(?=.\d)(?=.[a-z])(?=.*[A-Z]).{8,10}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"/></td>
    </tr>
    <tr>
      <td>Re-Type Password</td>
      <td><label for="txt_retypepassword"></label>
      <input required type="text" name="txt_retypepassword" id="txt_retypepassword" pattern="(?=.\d)(?=.[a-z])(?=.*[A-Z]).{8,10}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"/></td>
    </tr>
    <tr>
      <td colspan="2"><input type="submit" name="btn_change" id="btn_change" value="changepassword" />
      <input type="reset" name="btn_cancel" id="btn_cancel" value="cancel" /></td>
    </tr>
  </table>
</form>
</body>
</html>
