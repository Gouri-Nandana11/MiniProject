
<?php
ob_start();
include("Head.php");
?>
<?php
include("../Assets/Connection/Connection.php");
//session_start();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>My Service booking</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
    <div class="container mt-5">
        <table class="table table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>Sl.no</th>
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
                            INNER JOIN tbl_customer g ON s.customer_id = g.customer_id 
                            INNER JOIN tbl_services p ON c.service_id = p.service_id 
                            WHERE s.customer_id = " . $_SESSION['uid'];
                
                $result = $con->query($selQry);
                $i = 0;
                while ($data = $result->fetch_assoc()) {
                    $i++;
                ?>  
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $data['customer_name']; ?></td>
                        <td><?php echo $data['sb_date']; ?></td>
                        <td><?php echo $data['sb_time']; ?></td>
                        <td><?php echo $data['service_name']; ?></td>
                        <td>
                            <?php
                            if ($data['sb_status'] == 0) {
                                echo "Waiting";
                            } else if ($data['sb_status'] == 1) {
                                echo "Booking Accepted";
                            } else if ($data['sb_status'] == 2) {
                                echo "Booking Rejected";
                            } else if ($data['sb_status'] == 4) {
                                echo "Finished";
                            }
                            ?>
                        </td>
                        <td>
                            <?php
                            if ($data['sb_status'] == 1) {
                            ?>
                                <a href="Payment.php?sbid=<?php echo $data['sb_id']; ?>" class="btn btn-primary">Payment</a>
                            <?php
                            } else if ($data['sb_status'] == 4) {
                            ?>
                                <a href="SalonRating.php?id=<?php echo $data['sb_id'];?> class="btn btn-secondary">Rate Now</a>
                            <?php
                            }
                            ?>
                        </td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</form>

</body>
</html>
<?php
                                                 include("Foot.php");
                                                 ob_flush();
                                                 ?>