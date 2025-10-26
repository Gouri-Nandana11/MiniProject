<?php
include('../Connection/Connection.php');
?><table border="1" cellspacing="15" cellpadding="5">
<tr>
<?php
$selQry="select * from tbl_product p inner join tbl_brand b on p.brand_id=b.brand_id inner join tbl_subcategory s on p.subcategory_id=s.subcategory_id inner join tbl_category c on s.category_id=c.category_id where TRUE";
if($_GET['cat']!=""){
	$selQry = $selQry." and c.category_id=".$_GET['cat'];
}
if($_GET['subcat']!=""){
	$selQry = $selQry." and s.subcategory_id=".$_GET['subcat'];
}
if($_GET['brand']!=""){
	$selQry = $selQry." and b.brand_id=".$_GET['brand'];
}
if($_GET['pname']!=""){
	$name=$_GET['pname'];
	$selQry = $selQry." and p.product_name like '%$name%'";
}
$reslt=$con-> query($selQry);
$i=0;
while($data=$reslt->fetch_assoc()){
	$i++;
	?>
    
		<td>
		<p><?php echo $data['product_id']?></p>
		<p><?php echo $data['product_name']?></p>
        <p><?php echo $data['product_price']?></p>
        <p><?php echo $data['product_photo']?></p>
        <p><img src="../Assets/Files/Salon/Product/<?php echo $data['product_photo']; ?>" width="100" height="100" /></p>
        
        </td>
        <?php
		if($i%4==0){
			echo "</tr><tr>";
		}
}

?>
</tr>
</table>