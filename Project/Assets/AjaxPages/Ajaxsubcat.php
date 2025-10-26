
<option value="">Select Subcategory</option>
<?php
include("../Connection/Connection.php");
$id=$_GET['cid'];
$selQry="select * from tbl_subcategory where category_id=".$id;
$result=$con->query($selQry);
	while($data=$result->fetch_assoc()){
	?>
    <option value="<?php echo $data['subcategory_id'] ?>"><?php echo $data['subcategory_name'] ?></option>
    <?php
	}
?>