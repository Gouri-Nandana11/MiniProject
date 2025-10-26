<?php
ob_start();
include("Head.php");
?>


<?php
include("../Assets/Connection/Connection.php");
//session_start();

$SelQry="select * from tbl_customer u inner join tbl_place p on u.place_id=p.place_id inner join tbl_district d on p.district_id=d.district_id where customer_id=".$_SESSION['uid'];
$result=$con->query($SelQry);
$row=$result->fetch_assoc();


?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>

<div class="container mt-5">
    <form id="form1" name="form1" method="post" action="">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Customer Profile</h4>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <img src="../Assets/Files/Customer/<?php echo $row['customer_photo'];?>" class="img-fluid rounded-circle" alt="Customer Photo" height="400"/>
                </div>
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Name:</strong></td>
                        <td><?php echo $row['customer_name'];?></td>
                    </tr>
                    <tr>
                        <td><strong>Email:</strong></td>
                        <td><?php echo $row['customer_email'];?></td>
                    </tr>
                    <tr>
                        <td><strong>Contact:</strong></td>
                        <td><?php echo $row['customer_contact'];?></td>
                    </tr>
                    <tr>
                        <td><strong>Address:</strong></td>
                        <td><?php echo $row['customer_address'];?></td>
                    </tr>
                    <tr>
                        <td><strong>District:</strong></td>
                        <td><?php echo $row['district_name'];?></td>
                    </tr>
                    <tr>
                        <td><strong>Place:</strong></td>
                        <td><?php echo $row['place_name'];?></td>
                    </tr>
                </table>
            </div>
            <div class="card-footer text-right">
                <a href="Editprofile.php" class="btn btn-primary">Edit Profile</a>
                <a href="ChangePassword.php" class="btn btn-secondary">Change Password</a>
            </div>
        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>


</body>
</html>
<?php
include("Foot.php");
ob_flush();
?>
