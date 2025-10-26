<?php
ob_start();
include("Head.php");
?>

<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST["btn_submit"])){
	$quantity=$_POST["txt_stock"];
	$insQry="insert into tbl_stock(stock_quantity,stock_date,product_id) values('$quantity',curdate(),'".$_GET['pID']."')";
	if($con-> query($insQry)){
		?>
        <script>
		alert('Updated');
		window.location="Stock.php?pID=<?php echo $_GET['pID'] ?>";
		</script>
        <?php
		
		
		}
	else{
		
		echo "error";
		}
	
}
if(isset($_GET["id"]))
	{
		$stockID=$_GET["id"];
		$delQry="delete from tbl_stock where stock_id=$stockID";
		if($con-> query($delQry))
		{
	?>
		<script>
					alert("Deleted");
					window.location="Stock.php?pID=<?php echo $_GET['ID'] ?>";
		</script>
	<?php
	
		}
	else
		{
			echo "Error";
		}
	}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Stock</title>
</head>

<body>
<div class="container mt-5">
    <form action="" method="post">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Add Stock Quantity</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="txt_stock" class="form-label">Stock Quantity</label>
                    <input type="text" name="txt_stock" id="txt_stock" class="form-control" />
                </div>
                <div class="text-center">
                    <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-primary">Submit</button>
                </div>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="card-header">
            <h5>Current Stock</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Sl. No</th>
                        <th>Product Name</th>
                        <th>Total Stock</th>
                        <th>Remaining</th>
                        <th>Stock Date</th>
                        <th>Quantity</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i = 0;
                    $selQry = "SELECT * FROM tbl_stock s INNER JOIN tbl_product p ON s.product_id = p.product_id where salon_id=".$_SESSION['sid'];
                    $result = $con->query($selQry);
                    while ($row = $result->fetch_assoc()) {
                       
                        $stock = "select sum(stock_quantity) as stock from tbl_stock where product_id = '" . $row["product_id"] . "'";
                        $result2 = $con->query($stock);
                        $row2=$result2->fetch_assoc();
                        
                        $stocka = "select sum(cart_quantity) as stock from tbl_cart where product_id = '" . $row["product_id"] . "'";
                        $result2a = $con->query($stocka);
                        $row2a=$result2a->fetch_assoc();
                        
                        $stock = $row2["stock"] - $row2a["stock"];

                        $i++;
                    ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $row["product_name"]; ?></td>
                           
                           <td><?php echo $row2['stock']?></td>
                           <td><?php echo $stock;?>
                           </td>
                            <td><?php echo $row["stock_date"]; ?></td>
                            <td><?php echo $row["stock_quantity"]; ?></td>
                            <td><a href="Stock.php?id=<?php echo $row["stock_id"]; ?>" class="btn btn-danger btn-sm">Delete</a></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

</body>
</html>
<?php
                                                 include("Foot.php");
                                                 ob_flush();
                                                 ?>