<?php
ob_start();
include("Head.php");
?>


<?php

session_start();

include("../Assets/Connection/Connection.php");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>SEARCH</title>
</head>


<body onload="getSearch()">
 <td><a href="">MyCart</a></td>
<form id="form1" name="form1"method="post">
<table border="" >

<table width="200" border="1" align="center">
  <tr>
    <td>Product Name</td>
    <td><label for="txt_pname"></label>
      <input type="text" name="txt_pname" id="txt_pname" onchange="getSearch()" /></td>
  </tr>
  <tr>
 <td>Category</td>
      <td>     <select name="selCategory" id="selCategory" onChange="getSubCat(this.value),getSearch()">
       <option value="">----select----</option>
        <?php
  	$selqry="select * from tbl_category";
	$result=$con-> query($selqry);
while($data=$result->fetch_assoc())
	{
	?>	
		
		 			 <option value="<?php echo $data['category_id']?>"><?php echo $data['category_name'];?></option>
      <?php
	}
	?>
    </select>
</td>
    </tr>
    <tr>
      <td>SubCategory</td>
      <td><select name="selSubCategory" id="SubCat" onchange="getSearch()">
       <option value="">----select----</option>
       </select></td>
    </tr>
     <td>Brand</td>
      <td><select name="brand_name" id="SubBrand" onchange="getSearch()">
       <option value="">----select----</option>
       <?php
       $selqry="select * from tbl_brand";
	$result=$con-> query($selqry);
	$i=0;
while($data=$result->fetch_assoc())
	{
	?>	
		
		 			 <option value="<?php echo $data['brand_id']?>"><?php echo $data['brand_name'];?></option>
      <?php
	}
	?>
       </select></td>

  <tr>
    <td colspan="2" align="center"><button type ="button" onclick="getSearch()"> Search </button></td>
    </tr>
</table>
<div id="result">

</div>
</form>
</body>
<script src="../Assets/JQ/jQuery.js"></script>
<script>
  function getSubCat(cid) {
    $.ajax({
      url: "../Assets/AjaxPages/Ajaxsubcat.php?cid=" + cid,
      success: function (result) {

        $("#SubCat").html(result);
      }
    });
  }
function getSearch(cid) {
	var cat=document.getElementById("selCategory").value;
	var pname=document.getElementById("txt_pname").value;
	var subcat=document.getElementById("SubCat").value;
	var brand=document.getElementById("SubBrand").value;
		console.log("category:"+cat);
		console.log("subcategory:"+subcat);
		console.log("productname:"+pname);
		console.log("brand:"+brand);
		
	
    $.ajax({
      url: "../Assets/AjaxPages/AjaxSearch.php?cat="+cat+"&pname="+pname+"&subcat="+subcat+"&brand="+brand,
      success: function (result) {

        $("#result").html(result);
      }
    });
  }
  
 function addCart(pid){
    $.ajax({
        url: '../Assets/AjaxPages/AjaxAddCart.php?pid=' + pid,
        success: function(response) {
            alert(response);
        }
    });
}
</script>
</html>
<?php
                                                 include("Foot.php");
                                                 ob_flush();
                                                 ?>