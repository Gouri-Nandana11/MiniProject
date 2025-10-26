<?php
ob_start();
include("Head.php");
?>

<?php


 include("../Assets/Connection/Connection.php");
 if(isset($_POST["btn_submit"]))

 {	
 	$brand=$_POST['brand_name'];
 	$salonid=$_SESSION['sid'];
	$category=$_POST["selCategory"];
	$subcategory=$_POST["selSubCategory"];
    $productname=$_POST["txt_pname"];
	$price=$_POST["txt_price"];
	$details=$_POST["txt_details"];
	
	
	$photo=$_FILES['file_photo']['name'];
	$tempphoto=$_FILES['file_photo']['tmp_name'];
	move_uploaded_file($tempphoto, '../Assets/Files/Salon/Product/'.$photo);
	
	
		$insQry="insert into tbl_product(product_name,product_price,product_details,product_photo,subcategory_id,salon_id,brand_id) values('$productname','$price','$details','$photo','$subcategory','$salonid','$brand')";
			if($con-> query($insQry))
		{
	?>
		<script>
					alert("inserted");
					window.location="Product.php"
		</script>
	<?php
		}
	else
		{
			echo "Error";
		}
 }
 if(isset($_GET["delID"]))
	{
		$productID=$_GET["delID"];
		$delQry="delete from tbl_product where product_id=$productID";
		if($con-> query($delQry))
		{
	?>
		<script>
					alert("Deleted");
					window.location="Product.php";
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
<title>PRODUCT</title>
</head>

<body>
<p><a href=>Home </a></p>
<div class="container mt-5">
    <form id="form1" name="form1" method="post" enctype="multipart/form-data">
        <div class="card">
            <div class="card-header">
                <h5>Product Information</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="selCategory" class="form-label">Category</label>
                    <select name="selCategory" class="form-select" onChange="getPlace(this.value)">
                        <option value="----select----">----select----</option>
                        <?php
                        $selqry = "SELECT * FROM tbl_category";
                        $result = $con->query($selqry);
                        while ($data = $result->fetch_assoc()) {
                        ?>
                            <option value="<?php echo $data['category_id']; ?>"><?php echo $data['category_name']; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="place" class="form-label">SubCategory</label>
                    <select name="selSubCategory" id="place" class="form-select">
                        <option value="----select----">----select----</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="brand_select" class="form-label">Brand</label>
                    <select name="brand_name" id="brand_select" class="form-select">
                        <option value="----select----">----select----</option>
                        <?php
                        $selqry = "SELECT * FROM tbl_brand";
                        $result = $con->query($selqry);
                        while ($data = $result->fetch_assoc()) {
                        ?>
                            <option value="<?php echo $data['brand_id']; ?>"><?php echo $data['brand_name']; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="txt_pname" class="form-label">Product Name</label>
                    <input type="text" name="txt_pname" id="txt_pname" class="form-control" />
                </div>

                <div class="mb-3">
                    <label for="txt_price" class="form-label">Price</label>
                    <input type="number" name="txt_price" id="txt_price" class="form-control" />
                </div>

                <div class="mb-3">
                    <label for="txt_details" class="form-label">Details</label>
                    <textarea name="txt_details" id="txt_details" class="form-control" cols="45" rows="5"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Photo</label>
                    <input type="file" name="file_photo" class="form-control" />
                </div>

                <div class="text-center">
                    <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-primary">Save</button>
                    <button type="reset" name="btn_cancel" id="btn_cancel" class="btn btn-secondary">Cancel</button>
                </div>
            </div>
        </div>
    </form>

    <div class="mt-5">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Sl No</th>
                    <th>Category</th>
                    <th>Subcategory</th>
                    <th>Brand</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Details</th>
                    <th>Photo</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $selQry = "SELECT * FROM tbl_product p 
                            INNER JOIN tbl_subcategory s ON p.subcategory_id = s.subcategory_id 
                            INNER JOIN tbl_category c ON s.category_id = c.category_id 
                            INNER JOIN tbl_brand b ON p.brand_id = b.brand_id 
                            WHERE p.salon_id = " . $_SESSION['sid'];
                $result = $con->query($selQry);
                $i = 0;
                while ($data = $result->fetch_assoc()) {
                    $i++;
                ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $data['category_name']; ?></td>
                        <td><?php echo $data['subcategory_name']; ?></td>
                        <td><?php echo $data['brand_name']; ?></td>
                        <td><?php echo $data['product_name']; ?></td>
                        <td><?php echo $data['product_price']; ?></td>
                        <td><?php echo $data['product_details']; ?></td>
                        <td><img src="../Assets/Files/Salon/Product/<?php echo $data['product_photo']; ?>" width="100" height="100" /></td>
                        <td>
                            <a href="Product.php?delID=<?php echo $data['product_id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                            <a href="Stock.php?pID=<?php echo $data['product_id']; ?>" class="btn btn-warning btn-sm">Add Stock</a>
                            <a href="Gallery.php?pID=<?php echo $data['product_id']; ?>" class="btn btn-info btn-sm">Add Photos</a>
                            <a href="Rating.php?pid=<?php echo $data['product_id']; ?>"class="btn btn-light btn-sm">View Rating</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>

</body>
<script src="../Assets/JQ/jQuery.js"></script>
<script>
  function getPlace(cid) {
    $.ajax({
      url: "../Assets/AjaxPages/Ajaxsubcat.php?cid=" + cid,
      success: function (result) {

        $("#place").html(result);
      }
    });
  }

</script>
</html>
<?php
                                                 include("Foot.php");
                                                 ob_flush();
                                                 ?>