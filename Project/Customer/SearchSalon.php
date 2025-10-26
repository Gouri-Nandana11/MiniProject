<?php
ob_start();
include("Head.php");
?>


<?php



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
    <div class="container mt-5">
        <h2 class="text-center">Salon Search</h2>
        <form id="form1" name="form1" method="post">
            <div class="card">
                <div class="card-body">
                    <div class="form-group">
                        <label for="txt_sname">Salon Name</label>
                        <input type="text" class="form-control" name="txt_pname" id="txt_sname" onchange="getSearch()" />
                    </div>
                    <div class="form-group">
                        <label for="seldist">District</label>
                        <select class="form-control" name="selCategory" id="seldist" onChange="getSubCat(this.value),getSearch()">
                            <option value="">----select----</option>
                            <?php
                            $selqry = "select * from tbl_district";
                            $result = $con->query($selqry);
                            while ($data = $result->fetch_assoc()) {
                            ?>
                                <option value="<?php echo $data['district_id'] ?>"><?php echo $data['district_name']; ?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="SubCat">Place</label>
                        <select class="form-control" name="selSubCategory" id="SubCat" onchange="getSearch()">
                            <option value="">----select----</option>
                            <?php
                            $selqry = "select * from tbl_place";
                            $result = $con->query($selqry);
                            while ($data = $result->fetch_assoc()) {
                            ?>
                                <option value="<?php echo $data['place_id'] ?>"><?php echo $data['place_name']; ?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                    <div class="text-center">
                        <button type="button" class="btn btn-primary" style="background:#232429;color:black;" onclick="getSearch()">Search</button>
                    </div>
                </div>
            </div>
        </form>

        <div id="result" class="row mt-4">
            <!-- Sample card structure for results -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Salon Name</h5>
                        <p class="card-text">Some description about the salon.</p>
                        <a href="#" class="btn btn-primary">View Details</a>
                    </div>
                </div>
            </div>
            <!-- Repeat the card structure for other salons -->
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        // Your JavaScript functions getSearch() and getSubCat() would be defined here
    </script>

</body>
<script src="../Assets/JQ/jQuery.js"></script>
<script>
    function getSubCat(cid) {
        $.ajax({
            url: "../Assets/AjaxPages/AjaxPlaces.php?pid=" + pid,
            success: function(result) {

                $("#SubCat").html(result);
            }
        });
    }

    function getSearch(cid) {
        var sname = document.getElementById("txt_sname").value;
        var dist = document.getElementById("seldist").value;
        var place = document.getElementById("SubCat").value;

        console.log("Salonname:" + sname);
        console.log("District:" + dist);
        console.log("Place:" + place);



        $.ajax({
            url: "../Assets/AjaxPages/AjaxSalonSearch.php?sname=" + sname + "&dist=" + dist + "&place=" + place,
            success: function(result) {

                $("#result").html(result);
            }
        });
    }
</script>
<?php
include("Foot.php");
ob_flush();
?>