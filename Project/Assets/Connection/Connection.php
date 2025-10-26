<?php
$server="localhost";
$user="root";
$pw="";
$db="db_salon";
$con=mysqli_connect($server,$user,$pw,$db);
if(!$con){
	echo "Connection Error";
}
?>