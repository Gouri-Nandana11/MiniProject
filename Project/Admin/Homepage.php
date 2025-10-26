<?php
ob_start();
include("Head.php");
include("../Assets/Connection/Connection.php");
?>

                                                <!-- order-card start -->
                                                <!-- <div class="col-md-6 col-xl-3">
                                                    <div class="card bg-c-blue order-card">
                                                        <div class="card-block">
                                                            <h6 class="m-b-20">Orders Received</h6>
                                                            <h2 class="text-right"><i
                                                                    class="ti-shopping-cart f-left"></i><span>486</span>
                                                            </h2>
                                                            <p class="m-b-0">Completed Orders<span
                                                                    class="f-right">351</span></p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-xl-3">
                                                    <div class="card bg-c-green order-card">
                                                        <div class="card-block">
                                                            <h6 class="m-b-20">Total Sales</h6>
                                                            <h2 class="text-right"><i
                                                                    class="ti-tag f-left"></i><span>1641</span></h2>
                                                            <p class="m-b-0">This Month<span class="f-right">213</span>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-xl-3">
                                                    <div class="card bg-c-yellow order-card">
                                                        <div class="card-block">
                                                            <h6 class="m-b-20">Revenue</h6>
                                                            <h2 class="text-right"><i
                                                                    class="ti-reload f-left"></i><span>$42,562</span>
                                                            </h2>
                                                            <p class="m-b-0">This Month<span
                                                                    class="f-right">$5,032</span></p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-xl-3">
                                                    <div class="card bg-c-pink order-card">
                                                        <div class="card-block">
                                                            <h6 class="m-b-20">Total Profit</h6>
                                                            <h2 class="text-right"><i
                                                                    class="ti-wallet f-left"></i><span>$9,562</span>
                                                            </h2>
                                                            <p class="m-b-0">This Month<span class="f-right">$542</span>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div> -->
                                                <!-- order-card end -->

                                                <!-- statustic and process start -->
                                                
                                                <!-- statustic and process end -->
                                                <!-- tabs card start -->
                                                <div class="col-sm-12">
    <div class="card tabs-card">
        <div class="card-block p-0">
        <h4 class="card-title p-2">Recent Bookings</h4>
            <div class="table-responsive">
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
                        $selQry="select * from tbl_booking b inner join tbl_cart c on c.booking_id = b.booking_id inner join  tbl_product p on p.product_id = c.product_id  inner join tbl_salon k on k.salon_id=p.salon_id where booking_status>0 and cart_status>0"; 
                        $res=$con->query($selQry);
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
                            <td>
                                <img src="../Assets/Files/Salon/Product/<?php echo htmlspecialchars($row["product_photo"]); ?>" width="47" alt="Product Photo" class="img-fluid" />
                            </td>
                            <td><?php echo $row["cart_quantity"]; ?></td>
                            <td><?php echo "$" . number_format($totalamount, 2); ?></td>
                            <td><?php echo htmlspecialchars($row["salon_name"]); ?></td>
                            <td>
                                <?php 
                                if ($row["booking_status"] == 1) {
                                    echo '<span class="label label-warning">Payment Pending</span>'; 
                                } else if ($row["booking_status"] == 2) {
                                    echo '<span class="label label-success">Payment Completed</span>'; 
                                } else if ($row["booking_status"] == 3) {
                                    echo '<span class="label label-info">Product Packed</span>'; 
                                } else if ($row["booking_status"] == 4) {
                                    echo '<span class="label label-primary">Product Shipped</span>'; 
                                } else if ($row["booking_status"] == 5) {
                                    echo 'Order Completed '; 
                                }
                                ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

                                                <!-- tabs card end -->
                                                 <?php
                                                 include("Foot.php");
                                                 ob_flush();
                                                 ?>
