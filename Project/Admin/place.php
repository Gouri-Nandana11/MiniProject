<?php
ob_start();
include("Head.php");
?>
<?php
include("../Assets/Connection/Connection.php");

if(isset($_POST['btn_submit'])){
	$place=$_POST['txt_places'];
	$district=$_POST['sel_dist'];
	$insQry="insert into tbl_place(place_name,district_id) values('".$place."','".$district."')";
	if($con->query($insQry))
	{
		?>
        <script>
		alert('Inserted');
		//window.location="place.php";
		</script>
        <?php
	}
}

if(isset($_GET["pid"]))
{
	$delQry = "delete from tbl_place where place_id=".$_GET["pid"];
	if($con->query($delQry))
	{
		?>
        <script>
		alert('Data Deleted..');
		window.location="place.php";
		</script>
        <?php
	}	
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="" class="container mt-4">
    <div class="card">
        <div class="card-header text-center">
            <h4>Place Management</h4>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label for="sel_dist" class="form-label">District</label>
                <select name="sel_dist" id="sel_dist" class="form-select">
                    <option value="">Select District</option>
                    <?php
                    $selQry = "SELECT * FROM tbl_district";
                    $result = $con->query($selQry);
                    while ($data = $result->fetch_assoc()) {
                    ?>
                    <option value="<?php echo $data['district_id'] ?>"><?php echo htmlspecialchars($data['district_name']) ?></option>
                    <?php
                    }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="txt_places" class="form-label">Place</label>
                <input type="text" name="txt_places" id="txt_places" class="form-control" />
            </div>
            <div class="text-center">
                <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-primary">Submit</button>
                <button type="reset" class="btn btn-secondary">Clear</button>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <h5>Places List</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="thead-light">
                    <tr>
                        <th>Sl. No</th>
                        <th>Place</th>
                        <th>District</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $selQuery = "SELECT * FROM tbl_place p INNER JOIN tbl_district d ON p.district_id = d.district_id";
                    $resultP = $con->query($selQuery);
                    $i = 0;
                    while ($dataP = $resultP->fetch_assoc()) {
                        $i++;
                    ?> 
                    <tr>
                        <td><?php echo $i ?></td>
                        <td><?php echo htmlspecialchars($dataP['place_name']) ?></td>
                        <td><?php echo htmlspecialchars($dataP['district_name']) ?></td>
                        <td>
                            <a href="#" class="btn btn-warning btn-sm">Edit</a>
                            <a href="place.php?pid=<?php echo $dataP['place_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this place?');">Delete</a>
                        </td>
                    </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</form>

</body>
</html>
<?php
                                                 include("Foot.php");
                                                 ob_flush();
                                                 ?>
