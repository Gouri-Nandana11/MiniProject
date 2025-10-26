<?php
include('../Connection/Connection.php');
?>

<div class="container mt-5">
    <div class="row">
        <?php
        $selQry = "SELECT * FROM tbl_salon s 
                    INNER JOIN tbl_place p ON s.place_id = p.place_id 
                    INNER JOIN tbl_district d ON p.district_id = d.district_id 
                    WHERE TRUE";
        
        if ($_GET['dist'] != "") {
            $selQry .= " AND p.district_id=" . $_GET['dist'];
        }
        if ($_GET['place'] != "") {
            $selQry .= " AND s.place_id=" . $_GET['place'];
        }
        if ($_GET['sname'] != "") {
            $name = $_GET['sname'];
            $selQry .= " AND s.salon_name LIKE '%$name%'";
        }

        $reslt = $con->query($selQry);
        
        while ($data = $reslt->fetch_assoc()) {
			$id=$data['salon_id'];
			$query = "SELECT SUM(rating_values) as rating, COUNT(*) as count FROM tbl_rating WHERE salon_id = $id";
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
    <div class="card h-100">
        <img src="../Assets/Files/Salon/Logo/<?php echo $data['salon_logo']; ?>" class="card-img-top" alt="<?php echo $data['salon_name']; ?>" style="height: 200px; object-fit: cover;">
       
       
        <div class="card-body">
            <h5 class="card-title"><?php echo $data['salon_name']; ?></h5>
            <p class="card-text">Open: <?php echo $data['salon_stime']; ?> - Close: <?php echo $data['salon_ctime']; ?></p>
        </div>
		<a href="SalonRating.php?id=<?php echo $data['salon_id'];?>&action=view" style="text-decoration:none;"><div class='star-rating' text-align='center' style="color: #DEAD6F;font-size:30px;">
		<?php
for ($i = 1; $i <= 5; $i++) {
	if ($i <= $averageRating) {
		echo "<span>&#9733;</span>"; // Filled star
	} else {
		echo "<span>&#9734;</span>"; // Empty star
	}
}
		?>
		</div>
        <div class="card-footer text-center">
            <a href="BookService.php?sid=<?php echo $data['salon_id']; ?>" class="btn btn-primary "style=background:#232429;color:black;">Book Services</a>
        </div>
    </div>
</div>

        <?php
        }
        ?>
    </div>
</div>