
<?php
ob_start();
include("Head.php");
?>
<?php
include("../Assets/Connection/Connection.php");

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<div class="container mt-5">
        <h2 class="text-center">Date Selection Form</h2>
        <form id="form1" name="form1" method="post" action="">
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="txt_start">Start Date</label>
                    <input type="date" class="form-control" name="txt_start" id="txt_start" max="<?php echo date('Y-m-d'); ?>" required />
                </div>
                <div class="form-group col-md-6">
                    <label for="txt_end">End Date</label>
                    <input type="date" class="form-control" name="txt_end" id="txt_end" max="<?php echo date('Y-m-d'); ?>" required />
                </div>
            </div>
            <div class="form-group text-center">
                <input type="submit" class="btn btn-primary" name="btn_submit" id="btn_submit" value="Submit" />
            </div>
        </form>
        <table class="table table-bordered table-hover">
    <tr>
        <td>Sl No.</td>
        <td>Product</td>
        <td>Photo</td>
        <td>Price</td>
        <td>Quantity</td>
        </tr>
<?php
if(isset($_POST['btn_submit'])){
   $start=$_POST['txt_start'];
    $end=$_POST['txt_end'];
    
	  $SelQry="SELECT * FROM tbl_booking b inner join tbl_cart c on c.booking_id=b.booking_id INNER JOIN tbl_product p on p.product_id=c.product_id where b.booking_date BETWEEN '$start' and '$end'";
	$result=$con->query($SelQry);
	$i=0;
	while($row=$result->fetch_assoc()){
		$i++;
		?>
        
        
        <tr>
        <td><?php echo $i;?></td>
        <td><?php echo $row['product_name']?></td>
        <td><img src="../Assets/Files/Salon/Product/<?php echo $row["product_photo"] ?>" width="200" height="200" /></td>
        <td><?php echo $row['product_price']?></td>
        <td><?php echo $row['cart_quantity']?></td>
        </tr>
       
        <?php
	}
}
?>
 </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.7/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
   
</body>
</html>
<?php
include("Foot.php");
ob_flush();
?>