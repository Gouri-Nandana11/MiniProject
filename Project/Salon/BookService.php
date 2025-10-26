<?php
ob_start();
include("Head.php");
?>


<?php
include("../Assets/Connection/Connection.php");

if(isset($_POST['btn_submit'])){
	$service=$_POST['sel_serv'];
	$rate=$_POST['txt_rate'];
	$date=$_POST['txt_date'];
	$time=$_POST["txt_time"];
	
	$insQry="insert into tbl_servicebooking(ss_id,sb_date,sb_time,sb_fordate,customer_id) values('".$service."','".$date."','".$time."',curdate(),'".$_SESSION['uid']."')";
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

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Book Services</title>
</head>

<body>
<div class="container mt-5">
    <form action="" method="post">
        <div class="card">
            <div class="card-header">
                <h5>Book a Service</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="sel_serv" class="form-label">Service</label>
                    <select name="sel_serv" id="sel_serv" class="form-select" onChange="getRate(this.value)">
                        <option value="">Select services</option>
                        <?php 
                        $selQueryw = "SELECT * FROM tbl_salonservices s INNER JOIN tbl_services c ON s.service_id=c.service_id WHERE salon_id=" . $_GET['sid'];
                        $result = $con->query($selQueryw);
                        while ($data = $result->fetch_assoc()) {
                        ?>
                            <option value="<?php echo $data['ss_id']; ?>"><?php echo $data['service_name']; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="txt_rate" class="form-label">Rate</label>
                    <input type="text" name="txt_rate" id="txt_rate" class="form-control" readonly />
                </div>

                <div class="mb-3">
                    <label for="txt_date" class="form-label">Date</label>
                    <input type="date" name="txt_date" id="txt_date" class="form-control" />
                </div>

                <div class="mb-3">
                    <label for="txt_time" class="form-label">Time</label>
                    <input type="time" name="txt_time" id="txt_time" class="form-control" />
                </div>

                <div class="text-center">
                    <button type="submit" name="btn_submit" class="btn btn-primary">Submit</button>
                </div>
            </div>
        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

</body>
 <script src="../Assets/JQ/jQuery.js"></script>
<script>
  function getRate(sid) {
    $.ajax({
      url: "../Assets/AjaxPages/AjaxRate.php?sid=" + sid,
      success: function (result) {

        document.getElementById('txt_rate').value=result
      }
    });
  }

</script>
</html>
<?php
                                                 include("Foot.php");
                                                 ob_flush();
                                                 ?>