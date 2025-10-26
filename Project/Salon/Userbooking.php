<?php
ob_start();
include("Head.php");
?>


<?php


include("../Assets/Connection/Connection.php");
$selQry="select *from tbl_booking b inner join tbl_cart c on c.booking_id=b.booking_id inner join tbl_product p on p.product_id=c.product_id where p.salon_id='".$_SESSION["sid"]."' and b.booking_status!='0' and c.cart_status!='0'";

$res=$con->query($selQry);
if(isset($_GET["cid"]))

	{
		$upQry="update tbl_booking set booking_status='".$_GET["sts"]."' where booking_id='".$_GET["cid"]."' ";
		if($con->query($upQry))
		{
			?>
            <script>
				window.location="UserBooking.php";
			</script>
            <?php
		}
	}
	?>
    
            	




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" 
          integrity="sha384-KyZXEJ6HeQp1L5M8f4f5Eq1TAfmi9wE4J6vKb6Dqxjz7Hg0yHzE+R7vL3W4l0hJ7" crossorigin="anonymous">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Arial', sans-serif;
            padding-top: 40px;
        }

        h1 {
            color: #333;
            font-weight: bold;
        }

        .table-container {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin: 20px 0;
        }

        .table th, .table td {
            text-align: center;
            vertical-align: middle;
        }

        .table img {
            width: 50px;
            height: auto;
            border-radius: 5px;
        }

        .btn-custom {
            background-color: #6c5ce7;
            border: none;
            color: white;
            padding: 8px 15px;
            font-size: 14px;
            border-radius: 5px;
            text-decoration: none;
        }

        .btn-custom:hover {
            background-color: #5a4fb3;
        }

        .action-btns a {
            text-decoration: none;
            color: #007bff;
        }

        .action-btns a:hover {
            text-decoration: underline;
        }

        .status-pending {
            color: #f0ad4e;
        }

        .status-completed {
            color: #5bc0de;
        }

        .status-shipped {
            color: #5cb85c;
        }

        .status-delivered {
            color: #28a745;
        }

        .status-closed {
            color: #6c757d;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1 class="text-center mb-4">Order Details</h1>

        <div class="table-container">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>SlNo</th>
                        <th>Name</th>
                        <th>Photo</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total Amount</th>
                        <th>Action</th>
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
                        <td><?php echo $row["product_name"]; ?></td>
                        <td><img src="../Assets/Files/Salon/Product/<?php echo $row["product_photo"]; ?>" alt="Product Photo"></td>
                        <td><?php echo $row["cart_quantity"]; ?></td>
                        <td><?php echo $row["product_price"]; ?></td>
                        <td><?php echo $totalamount; ?></td>
                        <td class="action-btns">
                            <?php 
                            if ($row["booking_status"] == 1) {
                                echo "<span class='status-pending'>Payment Pending...</span>";
                            } else if ($row["cart_status"] == 2) {
                                echo 'Item Cancelled';   
                            } else if ($row["booking_status"] == 2) {
                                echo "Payment Completed / <a href='UserBooking.php?cid=" . $row["booking_id"] . "&sts=3' class='btn-custom'>Pack Product</a>";
                            } else if ($row["booking_status"] == 3) {
                                echo "Product Packed / <a href='UserBooking.php?cid=" . $row["booking_id"] . "&sts=4' class='btn-custom'>Ship Product</a>";
                            } else if ($row["booking_status"] == 4) {
                                echo "Product Shipped / <a href='UserBooking.php?cid=" . $row["booking_id"] . "&sts=5' class='btn-custom'>Product Delivered</a>";
                            } else if ($row["booking_status"] == 5) {
                                echo "<span class='status-closed'>Order Completed</span>";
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
    </div>

    <!-- Bootstrap JS and Popper.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz4fnFO9gybWks1K4Wg0m6O7Y16o8F6KZxqrc5H19M8Q8B1gPz5xKnof2E4" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js" integrity="sha384-pzjw8f+ua7Kw1TIq0x5F4FiA7H1t7mhZ5cRffO5osnrH/tiJHF7oP+g6eMQzzv9J" crossorigin="anonymous"></script>

</body>



</html>
<?php
                                                 include("Foot.php");
                                                 ob_flush();
                                                 ?>