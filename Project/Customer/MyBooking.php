<?php
ob_start();
include("Head.php");
?>

<?php

//session_start();
include("../Assets/Connection/Connection.php");
	if(isset($_GET['cid'])){
        $upd="UPDATE tbl_cart set cart_status=2 where cart_id=".$_GET['cid'];
        if($updt=$con->query($upd)){
            ?>
            <script>
                alert("Order Cancelled. Your refund will be processed and should be credited within 48 hours. Thank you for your patience")
            </script>
            <?php
        }
    }
		$selQry="select * from tbl_booking b inner join tbl_cart c on c.booking_id = b.booking_id inner join  tbl_product p on p.product_id = c.product_id  inner join tbl_salon k on k.salon_id=p.salon_id where customer_id='".$_SESSION["uid"]."' and booking_status>0 and cart_status>0"; 
	$res=$con->query($selQry);
	?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>My Booking</title>
</head>

<body>
	<br><br><br><br><br>
	<div id="tab" align="center">

	<div class="container mt-5">
    <h2 class="text-center">Your Booking</h2>
    <form id="form1" name="form1" method="post" action="">
        <table class="table table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>SlNo</th>
                    <th>Name</th>
                    <th>Photo</th>
                    <th>Quantity</th>
                    <th>Total Amount</th>
                    <th>Salon Name</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                while ($row = $res->fetch_assoc()) {
                    $quantity = $row["cart_quantity"];
                    $price = $row["product_price"];
                    $totalamount = $quantity * $price;
                    $i++;
                ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo htmlspecialchars($row["product_name"]); ?></td>
                    <td><img src="../Assets/Files/Salon/Product/<?php echo htmlspecialchars($row["product_photo"]); ?>" width="47" alt="Product Photo" /></td>
                    <td><?php echo $row["cart_quantity"]; ?></td>
                    <td><?php echo "$" . number_format($totalamount, 2); ?></td>
                    <td><?php echo htmlspecialchars($row["salon_name"]); ?></td>
                    <td>
                        <?php 
                        if ($row["cart_status"] <= 1) {
                            echo '<a href="MyBooking.php?cid=' . $row["cart_id"] . '">Cancel Order</a> <br>';   
                        }
                        if ($row["cart_status"] == 2) {
                            echo 'Item Cancelled';   
                        }
                        else if ($row["booking_status"] == 1) {
                            echo "Payment Pending"; 
                        } else if ($row["booking_status"] == 2) {
                            echo "Payment Completed"; 
                        } else if ($row["booking_status"] == 3) {
                            echo "Product Packed"; 
                        } else if ($row["booking_status"] == 4) {
                            echo "Product Shipped"; 
                        } else if ($row["booking_status"] == 5) {
                            echo 'Order Completed / <a href="PostComplaint.php?pid=' . $row["product_id"] . '">PostComplaint</a> <br> <a href="Rating.php?pid=' . $row["product_id"] . '">Rate</a> <br> <a href="bill.php?id=' . $row["cart_id"] . '">View bill</a>'; 
                        } 
                        ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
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