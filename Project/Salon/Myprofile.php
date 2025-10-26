<?php
ob_start();
include("Head.php");
?>


<?php
include("../Assets/Connection/Connection.php");


$SelQry="select * from tbl_salon u inner join tbl_place p on u.place_id=p.place_id inner join tbl_district d on p.district_id=d.district_id where salon_id=".$_SESSION['sid'];
$result=$con->query($SelQry);
$row=$result->fetch_assoc();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>My Profile</title>
</head>

<body>
<div class="container mt-5">
        <div class="card">
            <div class="card-header text-center">
                <img src="../Assets/Files/Salon/Logo/<?php echo $row['salon_logo'];?>" class="img-fluid" alt="Salon Logo" style="max-height: 200px;">
                <h3 class="mt-3"><?php echo $row['salon_name'];?></h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <td><strong>Name</strong></td>
                            <td><?php echo $row['salon_name'];?></td>
                        </tr>
                        <tr>
                            <td><strong>Email</strong></td>
                            <td><?php echo $row['salon_email'];?></td>
                        </tr>
                        <tr>
                            <td><strong>Contact</strong></td>
                            <td><?php echo $row['salon_contact'];?></td>
                        </tr>
                        <tr>
                            <td><strong>Address</strong></td>
                            <td><?php echo $row['salon_address'];?></td>
                        </tr>
                        <tr>
                            <td><strong>District</strong></td>
                            <td><?php echo $row['district_name'];?></td>
                        </tr>
                        <tr>
                            <td><strong>Place</strong></td>
                            <td><?php echo $row['place_name'];?></td>
                        </tr>
                        <tr>
                            <td><strong>Opening Time</strong></td>
                            <td><?php echo $row['salon_stime'];?></td>
                        </tr>
                        <tr>
                            <td><strong>Closing  Time</strong></td>
                            <td><?php echo $row['salon_ctime'];?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="card-footer text-center">
                <a href="Editprofile.php" class="btn btn-primary">Edit Profile</a>
                <a href="ChangePassword.php" class="btn btn-secondary">Change Password</a>
            </div>
        </div>
    </div>

</body>
</html>
<?php
                                                 include("Foot.php");
                                                 ob_flush();
                                                 ?>
