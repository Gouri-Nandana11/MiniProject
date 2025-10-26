<?php
ob_start();
include("Head.php");
?>


<?php
include("../Assets/Connection/Connection.php");


 
if(isset($_GET['aid']))
	{
	$UpsQry="update tbl_servicebooking set sb_status=".$_GET['status']." where sb_id=".$_GET['aid'];
	if($con->query($UpsQry))
	{
		echo "Updated";
	}
	
	
	else
	{echo "Error";
	}

	}	
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>My Service booking</title>
</head>

<body>

<div class="container mt-5">
    <form id="form1" name="form1" method="post" action="">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Sl. No</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Service</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $selQry = "SELECT * FROM tbl_servicebooking s 
                            INNER JOIN tbl_salonservices c ON s.ss_id = c.ss_id 
                            INNER JOIN tbl_salon g ON c.salon_id = g.salon_id 
                            INNER JOIN tbl_services p ON c.service_id = p.service_id 
                            WHERE c.salon_id = " . $_SESSION['sid'];
                
                $result = $con->query($selQry);
                $i = 0;
                while($data = $result->fetch_assoc()) {
                    $i++;
                ?>	  
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $data['salon_name']; ?></td>
                        <td><?php echo $data['sb_date']; ?></td>
                        <td><?php echo $data['sb_time']; ?></td>
                        <td><?php echo $data['service_name']; ?></td>
                        <td>
                            <?php
                            switch($data['sb_status']) {
                                case 0: echo "Waiting"; break;
                                case 1: echo "Booking Accepted"; break;
                                case 2: echo "Booking Rejected"; break;
                                case 3: echo "Payment Completed"; break;
                                case 4: echo "Service Completed"; break;
                            }
                            ?>
                        </td>
                        <td>
                            <?php
                            if($data['sb_status'] == 0) {
                            ?>
                                <a href="ServiceBookings.php?aid=<?php echo $data['sb_id']; ?>&status=1" class="btn btn-success btn-sm">Accept</a>
                                <a href="ServiceBookings.php?aid=<?php echo $data['sb_id']; ?>&status=2" class="btn btn-danger btn-sm">Reject</a>
                            <?php
                            } else if($data['sb_status'] == 3) {
                            ?>
                                <a href="ServiceBookings.php?aid=<?php echo $data['sb_id']; ?>&status=4" class="btn btn-primary btn-sm">Finished</a>
                            <?php
                            }
                            ?>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

</body>
</html>
<?php
                                                 include("Foot.php");
                                                 ob_flush();
                                                 ?>