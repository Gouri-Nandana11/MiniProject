<?php
ob_start();
include("Head.php");
?>

<?php
include("../Assets/Connection/Connection.php");

if(isset($_POST['btn_submit'])){
	$service=$_POST['sel_serv'];
	$rate=$_POST['txt_rate'];
	
	$insQry="insert into tbl_salonservices(ss_rate,service_id,salon_id) values('".$rate."','".$service."','".$_SESSION['sid']."')";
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

if(isset($_GET["scid"]))
{
	$delQry = "delete from tbl_salonservices where ss_id=".$_GET["scid"];
	if($con->query($delQry))
	{
		?>
        <script>
		alert('Data Deleted..');
		window.location="SalonServices.php";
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
<div class="container mt-5">
    <form action="" method="post">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Add Salon Service</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="sel_serv" class="form-label">Service</label>
                    <select name="sel_serv" id="sel_serv" class="form-select">
                        <option value="">Select Services</option>
                        <?php 
                        $selQueryw = "SELECT * FROM tbl_services";
                        $result = $con->query($selQueryw);
                        while ($data = $result->fetch_assoc()) {
                        ?>
                            <option value="<?php echo $data['service_id']; ?>"><?php echo $data['service_name']; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="txt_rate" class="form-label">Rate</label>
                    <input type="text" name="txt_rate" id="txt_rate" class="form-control" />
                </div>
                <div class="text-center">
                    <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-primary">Submit</button>
                </div>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="card-header">
            <h5>Available Services</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Sl. No</th>
                        <th>Services</th>
                        <th>Rate</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $selQuery = "SELECT * FROM tbl_salonservices s INNER JOIN tbl_services c ON c.service_id = s.service_id where salon_id=".$_SESSION['sid'];
                    $resultP = $con->query($selQuery);
                    $i = 0;
                    while ($dataP = $resultP->fetch_assoc()) {
                        $i++;
                    ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $dataP['service_name']; ?></td>
                            <td><?php echo $dataP['ss_rate']; ?></td>
                            <td><a href="SalonServices.php?scid=<?php echo $dataP["ss_id"]; ?>" class="btn btn-danger btn-sm">Delete</a></td>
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