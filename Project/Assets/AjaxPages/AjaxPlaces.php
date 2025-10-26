<option value="">Select Place</option>
<?php
include("../Connection/Connection.php");
$id=$_GET['did'];
$selQry="select * from tbl_place where district_id=".$id;
$result=$con->query($selQry);
	while($data=$result->fetch_assoc()){
	?>
    <option value="<?php echo $data['place_id'] ?>"><?php echo $data['place_name'] ?></option>
    <?php
	}
?>