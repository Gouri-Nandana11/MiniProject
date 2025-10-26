<?php
include("../Connection/Connection.php");
$sid=$_GET['sid'];
$selQry="select * from tbl_salonservices where ss_id=".$sid;
$result=$con->query($selQry);
$data=$result->fetch_assoc();
	echo $data['ss_rate'];
?>