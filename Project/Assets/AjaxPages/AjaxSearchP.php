<?php

include("../Connection/Connection.php");
?>
<div class="container mt-4">
    <div class="row">
        <?php
        // Query to fetch products based on filters
        $selQry = "select * from tbl_product p 
                   inner join tbl_brand b on p.brand_id=b.brand_id 
                   inner join tbl_subcategory s on p.subcategory_id=s.subcategory_id 
                   inner join tbl_category c on s.category_id=c.category_id 
                   where TRUE";

        if ($_GET['categories'] != "") {
            $selQry .= " and c.category_id IN(" . $_GET['categories'] . ")";
        }
        if ($_GET['subcategories'] != "") {
            $selQry .= " and s.subcategory_id IN(" . $_GET['subcategories'] . ")";
        }
        if ($_GET['brands'] != "") {
            $selQry .= " and b.brand_id IN(" . $_GET['brands'] . ")";
        }
        if ($_GET['search'] != "") {
            $name = $_GET['search'];
            $selQry .= " and p.product_name like '%$name%'";
        }

        $reslt = $con->query($selQry);

        // Loop through each product
        while ($data = $reslt->fetch_assoc()) {
            $id=$data['product_id'];
            $query = "SELECT SUM(rating_values) as rating, COUNT(*) as count FROM tbl_rating WHERE product_id = $id";
$resultS = $con->query($query);
    
// Check if the query returned a resultS
    $rowS = $resultS->fetch_assoc();
    $totalRating = $rowS['rating'];
    $ratingCount = $rowS['count'];

    // Avoid division by zero
    if ($ratingCount > 0) {
        $averageRating = $totalRating / $ratingCount;
    } else {
        $averageRating = 0;
    }
        ?>
            <div class="col-md-3 mb-4">
                <div class="product-card">
                    <div class="product-image">
                        <img src="../Assets/Files/Salon/Product/<?php echo $data['product_photo']; ?>" alt="<?php echo $data['product_name']; ?>">
                    </div>
                    <div class="product-details">
                        <h5><?php echo $data['product_name']; ?></h5>
                        <p>Price: <?php echo $data['product_price']; ?></p>
                        <p>Brand: <?php echo $data['brand_name']; ?></p>
                        <a href="Rating.php?pid=<?php echo $data['product_id'];?>&action=view" style="text-decoration:none;"><div class='star-rating' align="center" style="color: #DEAD6F;font-size:30px;">
		<?php
for ($i = 1; $i <= 5; $i++) {
	if ($i <= $averageRating) {
		echo "<span>&#9733;</span>"; // Filled star
	} else {
		echo "<span>&#9734;</span>"; // Empty star
	}
}
		?>
		</div></a>
                        <button class="btn btn-sm btn-outline-primary" onclick="addCart(<?php echo $data['product_id']; ?>)">
                            <i class="fas fa-shopping-cart"></i> 
                        </button>
                    </div>
                </div>
            </div>
        <?php
        }
        ?>
    </div>
</div>
<style>
    .product-card {
    background-color: white;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    padding: 20px;
    text-align: center;
    height: 100%;
}

.product-image img {
    width: 100%;
    height: auto;
    border-radius: 10px;
    margin-bottom: 10px;
    height: 150px;
    object-fit: cover;
}

.product-details h5 {
    font-size: 1.2em;
    margin-bottom: 10px;
    color: #333;
}

.product-details p {
    color: #666;
    margin-bottom: 5px;
}

.product-card button {
    margin-top: 10px;
    display: inline-flex;
    align-items: center;
}

.product-card button i {
    margin-right: 5px;
}

</style>