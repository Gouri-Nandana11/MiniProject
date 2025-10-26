<?php
ob_start();
include("Head.php");
?>
<?php
include("../Assets/Connection/Connection.php");
$serviceName="";
$serviceId="";
if(isset($_POST['btn_submit'])){
	$service=$_POST['txt_dist'];
	$id=$_POST['txt_id'];
	if($id==""){
	$insQry="insert into tbl_services(service_name) values('".$service."')";
	if($con->query($insQry))
	{
		?>
        <script>
		alert('Inserted');
		window.location="service.php";
		</script>
        <?php
	}
	}
	else{
		$updQry="update tbl_services set service_name='".$service."' where service_id=".$id;
		if($con->query($updQry))
	{
		?>
        <script>
		alert('Updated');
		window.location="service.php";
		</script>
        <?php
	}	
	}
}

if(isset($_GET["did"]))
{
	$delQry = "delete from tbl_services where service_id=".$_GET["did"];
	if($con->query($delQry))
	{
		?>
        <script>
		alert('Data Deleted..');
		window.location="service.php";
		</script>
        <?php
	}	
}
if(isset($_GET['eid'])){
	$selEdit="select * from tbl_services where service_id=".$_GET['eid'];
	$resEdit=$con->query($selEdit);
	$dataEdit=$resEdit->fetch_assoc();
	$serviceName=$dataEdit['service_name'];
	$serviceId=$dataEdit['service_id'];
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
        <h2 class="mb-4 text-center">Manage Services</h2>

        <form id="form1" name="form1" method="post" action="" class="mb-5">
            <input type="hidden" name="txt_id" value="<?php echo $serviceId ?>">
            <div class="mb-3 row">
                <label for="txt_dist" class="col-sm-2 col-form-label">Service Name</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" name="txt_dist" id="txt_dist" value="<?php echo $serviceName ?>">
                </div>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-primary" name="btn_submit" id="btn_submit">Submit</button>
            </div>
        </form>

        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th scope="col">Sl. No</th>
                    <th scope="col">Service Name</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $selQry = "select * from tbl_services";
                $result = $con->query($selQry);
                $i = 0;
                while ($data = $result->fetch_assoc()) {
                    $i++;
                ?>
                <tr>
                    <th scope="row"><?php echo $i ?></th>
                    <td><?php echo $data['service_name'] ?></td>
                    <td>
                        <a href="service.php?eid=<?php echo $data['service_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="service.php?did=<?php echo $data['service_id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                    </td>
                </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
                                                 include("Foot.php");
                                                 ob_flush();
                                                 ?>